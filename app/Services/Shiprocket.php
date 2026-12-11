<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Shiprocket API wrapper. Docs: https://apidocs.shiprocket.in/
 * Login token 10 din chalta hai, hum 9 din cache me rakhte hain.
 */
class Shiprocket
{
    private const BASE = 'https://apiv2.shiprocket.in/v1/external';

    public function isConfigured()
    {
        return filled(config('shop.shiprocket.email')) && filled(config('shop.shiprocket.password'));
    }

    private function token()
    {
        return Cache::remember('shiprocket_token', now()->addDays(9), function () {
            $response = Http::timeout(20)->post(self::BASE . '/auth/login', [
                'email' => config('shop.shiprocket.email'),
                'password' => config('shop.shiprocket.password'),
            ]);

            if (! $response->successful() || ! $response->json('token')) {
                throw new \RuntimeException('Shiprocket login fail: ' . ($response->json('message') ?? $response->status()));
            }

            return $response->json('token');
        });
    }

    private function http()
    {
        return Http::withToken($this->token())->acceptJson()->timeout(25);
    }

    /**
     * Pincode pe delivery hoti hai ya nahi + kitne din me.
     * @return array ['available' => bool, 'etd' => '15 Dec 2026', 'days' => 3, 'cod' => bool, 'courier' => '...']
     */
    public function serviceability($pincode, $weight = null, $cod = false)
    {
        $response = $this->http()->get(self::BASE . '/courier/serviceability/', [
            'pickup_postcode' => config('shop.shiprocket.pickup_pincode'),
            'delivery_postcode' => $pincode,
            'weight' => $weight ?: config('shop.shiprocket.default_weight'),
            'cod' => $cod ? 1 : 0,
        ]);

        $couriers = collect($response->json('data.available_courier_companies', []));
        if (! $response->successful() || $couriers->isEmpty()) {
            return ['available' => false];
        }

        // Sabse jaldi pahunchane wala courier
        $best = $couriers->sortBy(fn ($c) => (int) ($c['estimated_delivery_days'] ?? 99))->first();

        return [
            'available' => true,
            'etd' => $best['etd'] ?? null,
            'days' => $best['estimated_delivery_days'] ?? null,
            'cod' => $couriers->contains(fn ($c) => ! empty($c['cod'])),
            'courier' => $best['courier_name'] ?? null,
        ];
    }

    /**
     * Hamare order ko Shiprocket pe banao. Order me shiprocket_order_id / shipment_id save hota hai.
     */
    public function createOrder(Order $order)
    {
        $order->loadMissing('items.product');
        $bill = $order->billing_address;
        $ship = $order->shipping_address;
        $cfg = config('shop.shiprocket');

        // Weight: product ka weight ("1.5 kg" jaisa) ho to wo, warna default
        $weight = $order->items->sum(function ($item) use ($cfg) {
            $w = (float) preg_replace('/[^0-9.]/', '', (string) $item->product?->product_weight);
            return ($w > 0 ? $w : $cfg['default_weight']) * $item->quantity;
        });

        [$billFirst, $billLast] = $this->splitName($bill['name']);
        [$shipFirst, $shipLast] = $this->splitName($ship['name']);
        $sameAddress = $bill == $ship;

        $payload = [
            'order_id' => $order->order_number,
            'order_date' => ($order->placed_at ?? now())->format('Y-m-d H:i'),
            'pickup_location' => $cfg['pickup_location'],
            'billing_customer_name' => $billFirst,
            'billing_last_name' => $billLast,
            'billing_address' => $bill['address_line1'],
            'billing_address_2' => $bill['address_line2'] ?? '',
            'billing_city' => $bill['city'],
            'billing_pincode' => $bill['pincode'],
            'billing_state' => $bill['state'],
            'billing_country' => $bill['country'] ?? 'India',
            'billing_email' => $order->customer_email,
            'billing_phone' => $this->phone($bill['phone'] ?? $order->customer_phone),
            'shipping_is_billing' => $sameAddress,
            'shipping_customer_name' => $shipFirst,
            'shipping_last_name' => $shipLast,
            'shipping_address' => $ship['address_line1'],
            'shipping_address_2' => $ship['address_line2'] ?? '',
            'shipping_city' => $ship['city'],
            'shipping_pincode' => $ship['pincode'],
            'shipping_state' => $ship['state'],
            'shipping_country' => $ship['country'] ?? 'India',
            'shipping_email' => $order->customer_email,
            'shipping_phone' => $this->phone($ship['phone'] ?? $order->customer_phone),
            'order_items' => $order->items->map(fn ($item) => [
                'name' => mb_substr($item->product_name, 0, 200),
                'sku' => $item->product_code ?: 'P' . $item->product_id,
                'units' => $item->quantity,
                'selling_price' => (float) $item->unit_price,
            ])->all(),
            'payment_method' => $order->payment_method === 'cod' ? 'COD' : 'Prepaid',
            'shipping_charges' => (float) $order->shipping_charge,
            'sub_total' => (float) $order->total - (float) $order->shipping_charge,
            'length' => $cfg['default_length'],
            'breadth' => $cfg['default_breadth'],
            'height' => $cfg['default_height'],
            'weight' => round(max($weight, 0.1), 2),
        ];

        $response = $this->http()->post(self::BASE . '/orders/create/adhoc', $payload);

        if (! $response->successful() || ! $response->json('order_id')) {
            $message = $response->json('message') ?? $response->body();
            if (is_array($errors = $response->json('errors'))) {
                $message .= ' ' . json_encode($errors);
            }
            throw new \RuntimeException('Shiprocket order fail: ' . $message);
        }

        $order->update([
            'shiprocket_order_id' => $response->json('order_id'),
            'shiprocket_shipment_id' => $response->json('shipment_id'),
            'awb_code' => $response->json('awb_code') ?: $order->awb_code,
            'courier_name' => $response->json('courier_name') ?: $order->courier_name,
            'tracking_status' => $response->json('status'),
            'shiprocket_error' => null,
        ]);

        return $order;
    }

    /**
     * Shipment ki tracking update karo (AWB, courier, status, activities).
     */
    public function track(Order $order)
    {
        if (! $order->shiprocket_shipment_id) {
            return $order;
        }

        $response = $this->http()->get(self::BASE . '/courier/track/shipment/' . $order->shiprocket_shipment_id);
        $data = $response->json('tracking_data');

        if (! $response->successful() || ! is_array($data)) {
            Log::warning('Shiprocket tracking fail', ['order' => $order->order_number, 'body' => $response->body()]);
            return $order;
        }

        $track = $data['shipment_track'][0] ?? [];
        $status = $track['current_status'] ?? null;

        $order->update([
            'awb_code' => $track['awb_code'] ?? $order->awb_code,
            'courier_name' => $track['courier_name'] ?? $order->courier_name,
            'tracking_status' => $status ?: $order->tracking_status,
            'tracking_data' => [
                'track_url' => $data['track_url'] ?? null,
                'edd' => $track['edd'] ?? null,
                'activities' => array_slice($data['shipment_track_activities'] ?? [], 0, 30),
            ],
            // Courier "DELIVERED" bole to order bhi delivered
            'status' => $status && stripos($status, 'deliver') !== false && stripos($status, 'undeliver') === false
                ? 'delivered'
                : $order->status,
        ]);

        return $order;
    }

    private function splitName($name)
    {
        $parts = explode(' ', trim((string) $name), 2);

        return [$parts[0], $parts[1] ?? ''];
    }

    // Shiprocket 10 digit mobile maangta hai
    private function phone($phone)
    {
        return substr(preg_replace('/\D/', '', (string) $phone), -10);
    }
}
