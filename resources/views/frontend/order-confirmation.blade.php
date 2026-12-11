@extends('frontend.layouts.layout')

@section('title', 'Order Confirmed')

@section('content')
  <main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="shop-checkout container mb-5">
      <h2 class="page-title">Order Received</h2>
      @include('frontend.partials.checkout-steps', ['step' => 3])

      <div class="text-center mb-5">
        <i class="fa fa-check-circle fa-4x" style="color:#2e7d32"></i>
        <h3 class="mt-3">Thank you! Aapka order place ho gaya.</h3>
        <p class="text-secondary mb-0">
          Order details <strong>{{ $order->customer_email }}</strong> pe bhi bheje jayenge.
          Order ki tracking "My Orders" me dekh sakte hain.
        </p>
      </div>

      <div class="order-info mb-4">
        <div><span>Order Number</span><strong>{{ $order->order_number }}</strong></div>
        <div><span>Date</span><strong>{{ ($order->placed_at ?? $order->created_at)->format('d M Y') }}</strong></div>
        <div><span>Total</span><strong>{{ \App\Models\Product::money($order->total) }}</strong></div>
        <div><span>Payment</span><strong>{{ $order->payment_label }}</strong></div>
      </div>

      <div class="row g-4">
        <div class="col-lg-8">
          @include('frontend.partials.order-items', ['order' => $order])
        </div>
        <div class="col-lg-4">
          @include('frontend.partials.order-totals', ['order' => $order])
          <div class="order-box mt-3">
            <h6 class="mb-1">Shipping To</h6>
            <div class="small">
              <strong>{{ $order->shipping_address['name'] ?? '' }}</strong> · {{ $order->shipping_address['phone'] ?? '' }}<br>
              {{ \App\Models\Order::formatAddress($order->shipping_address) }}
            </div>
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-center gap-2 mt-4">
        <a href="{{ route('account.orders.details', $order->order_number) }}" class="btn-store">View Order</a>
        <a href="{{ route('shop') }}" class="btn-store-outline">Continue Shopping</a>
      </div>
    </section>
  </main>
@endsection
