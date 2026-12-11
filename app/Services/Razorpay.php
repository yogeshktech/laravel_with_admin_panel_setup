<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * Razorpay ka chhota wrapper (SDK ki jagah seedha REST API).
 * Docs: https://razorpay.com/docs/api/orders/  |  Payment verify: signature = HMAC_SHA256(order_id|payment_id, key_secret)
 */
class Razorpay
{
    public function isConfigured()
    {
        return filled(config('shop.razorpay.key_id')) && filled(config('shop.razorpay.key_secret'));
    }

    public function keyId()
    {
        return config('shop.razorpay.key_id');
    }

    /**
     * Razorpay pe order banao. Amount paise me jaata hai (₹1 = 100).
     * @return array ['id' => 'order_XXXX', 'amount' => ..., ...]
     */
    public function createOrder($amountRupees, $receipt, array $notes = [])
    {
        $response = Http::withBasicAuth(config('shop.razorpay.key_id'), config('shop.razorpay.key_secret'))
            ->timeout(20)
            ->post('https://api.razorpay.com/v1/orders', [
                'amount' => (int) round($amountRupees * 100),
                'currency' => 'INR',
                'receipt' => $receipt,
                'notes' => $notes,
            ]);

        if (! $response->successful()) {
            throw new \RuntimeException('Razorpay order nahi bana: ' . ($response->json('error.description') ?? $response->body()));
        }

        return $response->json();
    }

    /**
     * Checkout ke baad browser se aaye payment ko verify karo (koi nakli success na bhej sake).
     */
    public function verifyPayment($razorpayOrderId, $paymentId, $signature)
    {
        $expected = hash_hmac('sha256', $razorpayOrderId . '|' . $paymentId, config('shop.razorpay.key_secret'));

        return hash_equals($expected, (string) $signature);
    }

    /**
     * Webhook ka signature: HMAC_SHA256(raw body, webhook_secret)
     */
    public function verifyWebhook($rawBody, $signature)
    {
        $secret = config('shop.razorpay.webhook_secret');
        if (! $secret) {
            return false;
        }

        return hash_equals(hash_hmac('sha256', $rawBody, $secret), (string) $signature);
    }
}
