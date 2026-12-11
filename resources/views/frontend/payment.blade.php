@extends('frontend.layouts.layout')

@section('title', 'Payment')

@php
    $money = fn ($v) => \App\Models\Product::money($v);
    $bill = $order->billing_address;
@endphp

@section('content')
  <main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="shop-checkout container mb-5" style="max-width:720px">
      <h2 class="page-title">Payment</h2>
      @include('frontend.partials.checkout-steps', ['step' => 2])

      <div class="order-box text-center py-4">
        <div class="text-secondary small">Order No.</div>
        <h4 class="mb-3">{{ $order->order_number }}</h4>
        <div class="text-secondary small">Amount to pay</div>
        <div class="pd-price__sale mb-3">{{ $money($order->total) }}</div>

        <button type="button" id="rzp-pay" class="btn-store px-5 py-3">
          <i class="fa fa-lock"></i> Pay {{ $money($order->total) }}
        </button>
        <div class="small text-secondary mt-3">
          Secure payment by Razorpay · UPI, Cards, Net Banking, Wallets
        </div>
        <a href="{{ route('checkout', ['mode' => session('checkout_mode.' . $order->id)]) }}" class="small d-inline-block mt-3">← Address / payment method badlein</a>
      </div>

      {{-- Razorpay success ke baad ye form server pe verify ke liye jaata hai --}}
      <form id="rzp-verify" method="POST" action="{{ route('payment.verify', $order->order_number) }}" class="d-none">
        @csrf
        <input type="hidden" name="razorpay_payment_id">
        <input type="hidden" name="razorpay_order_id">
        <input type="hidden" name="razorpay_signature">
      </form>
      <form id="rzp-failed" method="POST" action="{{ route('payment.failed', $order->order_number) }}" class="d-none">
        @csrf
        <input type="hidden" name="reason">
      </form>
    </section>
  </main>
@endsection

@push('scripts')
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <script>
    (function () {
      var verify = document.getElementById('rzp-verify');
      var failed = document.getElementById('rzp-failed');

      var rzp = new Razorpay({
        key: @json($keyId),
        order_id: @json($order->razorpay_order_id),
        amount: {{ (int) round($order->total * 100) }},
        currency: 'INR',
        name: @json(config('app.name')),
        description: @json('Order ' . $order->order_number),
        prefill: {
          name: @json($bill['name'] ?? ''),
          email: @json($order->customer_email),
          contact: @json($order->customer_phone)
        },
        theme: { color: '#C32929' },
        handler: function (res) {
          verify.razorpay_payment_id.value = res.razorpay_payment_id;
          verify.razorpay_order_id.value = res.razorpay_order_id;
          verify.razorpay_signature.value = res.razorpay_signature;
          verify.submit();
        }
      });

      rzp.on('payment.failed', function (res) {
        failed.reason.value = (res.error && res.error.description) || '';
        failed.submit();
      });

      document.getElementById('rzp-pay').addEventListener('click', function () { rzp.open(); });
      @unless (session('error'))
        rzp.open(); // page khulte hi popup (fail hone ke baad nahi, taaki message dikhe)
      @endunless
    })();
  </script>
@endpush
