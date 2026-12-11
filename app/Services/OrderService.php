<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderService
{
    public function __construct(private Shiprocket $shiprocket)
    {
    }

    /**
     * Cart ki lines se order banao (status "pending"; payment abhi baaki).
     */
    public function create(User $user, $lines, array $totals, array $billing, array $shipping, array $extra)
    {
        return DB::transaction(function () use ($user, $lines, $totals, $billing, $shipping, $extra) {
            $order = Order::create([
                'order_number' => 'TMP-' . uniqid(), // id milne ke baad asli number
                'user_id' => $user->id,
                'status' => 'pending',
                'payment_method' => $extra['payment_method'],
                'payment_status' => 'pending',
                'subtotal' => $totals['subtotal'],
                'tax_amount' => $totals['tax'],
                'shipping_charge' => $totals['shipping'],
                'total' => $totals['grand_total'],
                'customer_email' => $user->email,
                'customer_phone' => $billing['phone'],
                'gstin' => $extra['gstin'] ?? null,
                'billing_address' => $billing,
                'shipping_address' => $shipping,
                'notes' => $extra['notes'] ?? null,
            ]);

            // ORD-20261211-00042 (id se bana, isliye do order kabhi same number nahi paayenge)
            $order->update([
                'order_number' => config('shop.order_prefix') . '-' . now()->format('Ymd') . '-' . str_pad($order->id, 5, '0', STR_PAD_LEFT),
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'product_id' => $line->product->id,
                    'product_name' => $line->product->name,
                    'product_code' => $line->product->product_code,
                    'product_image' => $line->product->product_image,
                    'quantity' => $line->qty,
                    'unit_price' => $line->unit_price,
                    'unit_price_excl' => $line->unit_price_excl,
                    'tax_amount' => $line->tax,
                    'total' => $line->total,
                ]);
            }

            return $order;
        });
    }

    /**
     * Order confirm karo: payment ho gaya (Razorpay) ya COD chuna.
     * Ek order pe 2 baar call ho (browser + webhook) to bhi sirf pehli baar kaam karta hai.
     */
    public function confirm(Order $order, array $payment = [])
    {
        $confirmed = DB::transaction(function () use ($order, $payment) {
            $fresh = Order::whereKey($order->id)->lockForUpdate()->first();

            if ($fresh->status !== 'pending' && $fresh->status !== 'payment_failed') {
                return false; // pehle hi confirm ho chuka
            }

            $isOnline = $fresh->payment_method === 'razorpay';
            $fresh->update(array_merge([
                'status' => 'placed',
                'payment_status' => $isOnline ? 'paid' : 'pending',
                'paid_at' => $isOnline ? now() : null,
                'placed_at' => now(),
            ], $payment));

            // Stock ghatao (0 se neeche nahi)
            foreach ($fresh->items as $item) {
                if ($item->product_id) {
                    $qty = (int) $item->quantity;
                    Product::whereKey($item->product_id)->update([
                        'in_stock' => DB::raw("CASE WHEN in_stock > $qty THEN in_stock - $qty ELSE 0 END"),
                    ]);
                }
            }

            return true;
        });

        $order->refresh();

        if ($confirmed) {
            $this->pushToShiprocket($order);
        }

        return $order;
    }

    /**
     * Shiprocket pe order bhejo. Fail ho to error order me save (admin "Retry" kar sakta hai),
     * customer ka order fir bhi place rehta hai.
     */
    public function pushToShiprocket(Order $order)
    {
        if (! $this->shiprocket->isConfigured()) {
            $order->update(['shiprocket_error' => 'Shiprocket configure nahi hai (.env me SHIPROCKET_EMAIL / PASSWORD).']);
            return false;
        }

        try {
            $this->shiprocket->createOrder($order);
            return true;
        } catch (\Throwable $e) {
            Log::error('Shiprocket push failed', ['order' => $order->order_number, 'error' => $e->getMessage()]);
            $order->update(['shiprocket_error' => mb_substr($e->getMessage(), 0, 1000)]);
            return false;
        }
    }
}
