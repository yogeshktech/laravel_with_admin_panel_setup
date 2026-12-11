<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderService;
use App\Services\Razorpay;
use App\Services\Shiprocket;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    // ---------------- Cart ----------------

    public function allCart()
    {
        $lines = Cart::lines();

        return view('frontend.cart', [
            'lines' => $lines,
            'totals' => Cart::totals($lines),
        ]);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:100000'],
        ]);

        $product = Product::active()->find($data['product_id']);
        $error = $this->cannotBuy($product);
        if ($error) {
            return $this->respond($request, false, $error);
        }

        Cart::add($product, $data['quantity'] ?? $product->min_order_qty ?: 1);

        return $this->respond($request, true, '"' . \Illuminate\Support\Str::limit($product->name, 60) . '" cart me add ho gaya.');
    }

    public function update(Request $request)
    {
        $request->validate(['qty' => ['array'], 'qty.*' => ['integer', 'min:0']]);

        $products = Product::whereIn('id', array_keys($request->input('qty', [])))->get()->keyBy('id');
        foreach ($request->input('qty', []) as $id => $qty) {
            if ((int) $qty === 0) {
                Cart::remove($id);
            } elseif (isset($products[$id])) {
                Cart::update($products[$id], $qty);
            }
        }

        return redirect()->route('cart')->with('success', 'Cart update ho gaya.');
    }

    public function remove(Request $request, $id)
    {
        Cart::remove((int) $id);

        return $this->respond($request, true, 'Item cart se hata diya.', route('cart'));
    }

    /**
     * Buy Now: sirf ye product (normal cart ko chhue bina) seedha checkout pe.
     */
    public function buyNow(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:100000'],
        ]);

        $product = Product::active()->find($data['product_id']);
        if ($error = $this->cannotBuy($product)) {
            return back()->with('error', $error);
        }

        Cart::setBuyNow($product, $data['quantity'] ?? 1);

        // Login nahi hai to login ke baad yahin wapas aayega
        return redirect()->route('checkout', ['mode' => 'buy_now']);
    }

    // ---------------- Checkout ----------------

    public function checkout(Request $request)
    {
        $mode = $this->mode($request);
        $lines = Cart::lines($mode);
        if ($lines->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Cart khaali hai.');
        }

        $user = $request->user();
        $addresses = $user->addresses()->orderByDesc('is_default')->latest()->get();

        return view('frontend.checkout', [
            'lines' => $lines,
            'totals' => Cart::totals($lines),
            'mode' => $mode,
            'user' => $user,
            'addresses' => $addresses,
            'default' => $addresses->first(),
            'codEnabled' => config('shop.cod_enabled'),
            'razorpayReady' => app(Razorpay::class)->isConfigured(),
        ]);
    }

    public function placeOrder(Request $request, OrderService $orders, Razorpay $razorpay)
    {
        $mode = $this->mode($request);
        $methods = array_filter(['razorpay', config('shop.cod_enabled') ? 'cod' : null]);

        $addressRules = fn ($p, $required) => [
            "$p.name" => [$required, 'nullable', 'string', 'max:255'],
            "$p.phone" => [$required, 'nullable', 'regex:/^[6-9][0-9]{9}$/'],
            "$p.company" => ['nullable', 'string', 'max:255'],
            "$p.address_line1" => [$required, 'nullable', 'string', 'max:255'],
            "$p.address_line2" => ['nullable', 'string', 'max:255'],
            "$p.city" => [$required, 'nullable', 'string', 'max:100'],
            "$p.state" => [$required, 'nullable', 'string', 'max:100'],
            "$p.pincode" => [$required, 'nullable', 'digits:6'],
        ];
        $shipRequired = $request->boolean('same_as_billing') ? 'sometimes' : 'required';

        $data = $request->validate(array_merge(
            $addressRules('billing', 'required'),
            $addressRules('shipping', $shipRequired),
            [
                'gstin' => ['nullable', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][0-9A-Z]Z[0-9A-Z]$/i'],
                'payment_method' => ['required', Rule::in($methods)],
                'notes' => ['nullable', 'string', 'max:1000'],
            ]
        ), [
            '*.phone.regex' => '10 digit ka sahi mobile number daalein.',
            'gstin.regex' => 'GSTIN sahi format me nahi hai (15 characters).',
        ], [
            'billing.name' => 'name', 'billing.phone' => 'phone', 'billing.address_line1' => 'address',
            'billing.city' => 'city', 'billing.state' => 'state', 'billing.pincode' => 'pincode',
            'shipping.name' => 'shipping name', 'shipping.phone' => 'shipping phone', 'shipping.address_line1' => 'shipping address',
            'shipping.city' => 'shipping city', 'shipping.state' => 'shipping state', 'shipping.pincode' => 'shipping pincode',
        ]);

        // Price hamesha server pe dobara nikaalo (form se aayi price pe bharosa nahi)
        $lines = Cart::lines($mode);
        if ($lines->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Cart khaali hai.');
        }
        foreach ($lines as $line) {
            if ($error = $this->cannotBuy($line->product, $line->qty)) {
                return back()->withInput()->with('error', $error);
            }
        }

        if ($data['payment_method'] === 'razorpay' && ! $razorpay->isConfigured()) {
            return back()->withInput()->with('error', 'Online payment abhi available nahi hai. Kripya Cash on Delivery chunein.');
        }

        $clean = fn ($a) => array_merge(['country' => 'India'], array_map(fn ($v) => is_string($v) ? trim($v) : $v, $a));
        $billing = $clean($data['billing']);
        $shipping = $request->boolean('same_as_billing') ? $billing : $clean($data['shipping']);

        $user = $request->user();
        $order = $orders->create($user, $lines, Cart::totals($lines), $billing, $shipping, [
            'payment_method' => $data['payment_method'],
            'gstin' => isset($data['gstin']) ? strtoupper($data['gstin']) : null,
            'notes' => $data['notes'] ?? null,
        ]);

        // Address agli baar ke liye save (pehle se same address ho to dobara nahi)
        if ($request->boolean('save_address')) {
            $this->rememberAddress($user, $billing, strtoupper($data['gstin'] ?? '') ?: null);
            if (! $request->boolean('same_as_billing')) {
                $this->rememberAddress($user, $shipping, null);
            }
        }

        // Payment ke baad kaunsa cart khaali karna hai
        session(['checkout_mode.' . $order->id => $mode]);

        if ($order->payment_method === 'cod') {
            $orders->confirm($order);
            Cart::clear($mode);

            return redirect()->route('order.confirmation', $order->order_number);
        }

        try {
            $rzp = $razorpay->createOrder($order->total, $order->order_number, ['order_number' => $order->order_number]);
        } catch (\Throwable $e) {
            report($e);
            $order->update(['status' => 'payment_failed', 'payment_status' => 'failed']);

            return redirect()->route('checkout', ['mode' => $mode])->withInput()
                ->with('error', 'Payment shuru nahi ho paya. Thodi der baad try karein ya COD chunein.');
        }

        $order->update(['razorpay_order_id' => $rzp['id']]);

        return redirect()->route('payment.show', $order->order_number);
    }

    public function orderConfirmation(Request $request, $number)
    {
        $order = Order::with('items')->where('order_number', $number)
            ->where('user_id', $request->user()->id)->firstOrFail();

        if ($order->status === 'pending' && $order->payment_method === 'razorpay') {
            return redirect()->route('payment.show', $order->order_number);
        }

        return view('frontend.order-confirmation', compact('order'));
    }

    /**
     * Pincode pe delivery hoti hai ya nahi (product page / checkout ke liye, JSON).
     */
    public function checkPincode(Request $request, Shiprocket $shiprocket)
    {
        $request->validate(['pincode' => ['required', 'digits:6'], 'product' => ['nullable', 'integer']]);

        if (! $shiprocket->isConfigured()) {
            return response()->json(['available' => null, 'message' => 'Delivery available across India. Exact date order ke baad milegi.']);
        }

        $weight = null;
        if ($request->product && $product = Product::find($request->product)) {
            $weight = $product->product_weight;
        }

        try {
            $r = $shiprocket->serviceability($request->pincode, $weight, false);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['available' => null, 'message' => 'Abhi check nahi ho paya, thodi der baad try karein.']);
        }

        if (! $r['available']) {
            return response()->json(['available' => false, 'message' => 'Is pincode pe delivery abhi available nahi hai.']);
        }

        $msg = 'Delivery available';
        if ($r['etd']) {
            $msg .= ' · Expected by ' . $r['etd'];
        } elseif ($r['days']) {
            $msg .= ' · ' . $r['days'] . ' din me';
        }

        return response()->json(['available' => true, 'cod' => $r['cod'], 'message' => $msg . ($r['cod'] ? ' · COD available' : '')]);
    }


    // ---------------- helpers ----------------

    private function mode(Request $request)
    {
        return $request->input('mode') === 'buy_now' && Cart::items(Cart::BUY_NOW) ? Cart::BUY_NOW : Cart::CART;
    }

    /** Product kharida ja sakta hai? Nahi to wajah. */
    private function cannotBuy(?Product $product, $qty = null)
    {
        if (! $product) {
            return 'Ye product ab available nahi hai.';
        }
        if ($product->price <= 0) {
            return 'Is product ki price ke liye enquiry karein.';
        }
        if ($product->in_stock <= 0) {
            return '"' . $product->name . '" abhi out of stock hai.';
        }
        if ($qty !== null && $qty > $product->in_stock) {
            return '"' . $product->name . '" ke sirf ' . $product->in_stock . ' piece stock me hain.';
        }

        return null;
    }

    private function respond(Request $request, $ok, $message, $redirect = null)
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => $ok, 'message' => $message, 'count' => Cart::count()], $ok ? 200 : 422);
        }

        return ($redirect ? redirect($redirect) : back())->with($ok ? 'success' : 'error', $message);
    }

    private function rememberAddress($user, array $a, $gstin)
    {
        $exists = $user->addresses()
            ->where('address_line1', $a['address_line1'])->where('pincode', $a['pincode'])->where('name', $a['name'])
            ->exists();

        if (! $exists) {
            $user->addresses()->create(array_merge($a, [
                'gstin' => $gstin,
                'is_default' => ! $user->addresses()->exists(),
            ]));
        }
    }
}
