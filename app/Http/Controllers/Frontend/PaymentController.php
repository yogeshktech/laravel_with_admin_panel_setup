<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\Razorpay;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Razorpay flow:
 *  1) checkout pe order bana (status pending) + Razorpay order id
 *  2) payment page pe Razorpay ka popup khulta hai
 *  3) popup success -> verify() me signature check -> order confirm
 *  4) webhook() backup hai: browser band ho jaaye to bhi Razorpay server se bata deta hai
 */
class PaymentController extends Controller
{
    public function show(Request $request, Razorpay $razorpay, $number)
    {
        $order = $this->ownOrder($request, $number);

        if (! in_array($order->status, ['pending', 'payment_failed']) || $order->payment_method !== 'razorpay') {
            return redirect()->route('order.confirmation', $order->order_number);
        }

        if (! $order->razorpay_order_id || ! $razorpay->isConfigured()) {
            return redirect()->route('cart')->with('error', 'Online payment abhi available nahi hai.');
        }

        return view('frontend.payment', [
            'order' => $order,
            'keyId' => $razorpay->keyId(),
        ]);
    }

    public function verify(Request $request, Razorpay $razorpay, OrderService $orders, $number)
    {
        $order = $this->ownOrder($request, $number);
        $data = $request->validate([
            'razorpay_payment_id' => ['required', 'string', 'max:100'],
            'razorpay_order_id' => ['required', 'string', 'max:100'],
            'razorpay_signature' => ['required', 'string', 'max:255'],
        ]);

        $valid = $data['razorpay_order_id'] === $order->razorpay_order_id
            && $razorpay->verifyPayment($data['razorpay_order_id'], $data['razorpay_payment_id'], $data['razorpay_signature']);

        if (! $valid) {
            Log::warning('Razorpay signature mismatch', ['order' => $order->order_number]);
            $this->markFailed($order);

            return redirect()->route('payment.show', $order->order_number)
                ->with('error', 'Payment verify nahi ho paya. Agar paise kat gaye hain to hume contact karein.');
        }

        $orders->confirm($order, [
            'razorpay_payment_id' => $data['razorpay_payment_id'],
            'razorpay_signature' => $data['razorpay_signature'],
        ]);

        Cart::clear(session()->pull('checkout_mode.' . $order->id, Cart::CART));

        return redirect()->route('order.confirmation', $order->order_number)->with('success', 'Payment successful!');
    }

    /** Popup me payment fail hua (customer dobara try kar sakta hai). */
    public function failed(Request $request, $number)
    {
        $order = $this->ownOrder($request, $number);
        $this->markFailed($order);

        $reason = mb_substr((string) $request->input('reason'), 0, 200);

        return redirect()->route('payment.show', $order->order_number)
            ->with('error', 'Payment fail ho gaya' . ($reason ? ': ' . $reason : '') . '. Dobara try karein.');
    }

    /**
     * Razorpay Dashboard > Webhooks me URL: https://your-site.com/razorpay/webhook
     * Events: payment.captured, order.paid   Secret: .env ka RAZORPAY_WEBHOOK_SECRET
     */
    public function webhook(Request $request, Razorpay $razorpay, OrderService $orders)
    {
        $raw = $request->getContent();
        if (! $razorpay->verifyWebhook($raw, (string) $request->header('X-Razorpay-Signature'))) {
            return response()->json(['ok' => false], 400);
        }

        $event = $request->input('event');
        $payment = $request->input('payload.payment.entity', []);

        if (in_array($event, ['payment.captured', 'order.paid']) && ! empty($payment['order_id'])) {
            $order = Order::where('razorpay_order_id', $payment['order_id'])->first();
            if ($order) {
                $orders->confirm($order, ['razorpay_payment_id' => $payment['id'] ?? null]);
            }
        }

        return response()->json(['ok' => true]);
    }

    private function ownOrder(Request $request, $number)
    {
        return Order::where('order_number', $number)->where('user_id', $request->user()->id)->firstOrFail();
    }

    private function markFailed(Order $order)
    {
        if ($order->status === 'pending') {
            $order->update(['status' => 'payment_failed', 'payment_status' => 'failed']);
        }
    }
}
