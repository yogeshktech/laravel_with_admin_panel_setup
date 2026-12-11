@extends('frontend.layouts.layout')

@section('title', 'Order Details')

@php
    $track = $order->tracking_data ?? [];
    // Order ka safar: kahan tak pahuncha
    $flow = ['placed' => 'Placed', 'confirmed' => 'Confirmed', 'shipped' => 'Shipped', 'delivered' => 'Delivered'];
    $reached = array_search($order->status, array_keys($flow));
@endphp

@section('content')
  <main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="my-account container mb-5">
      <h2 class="page-title">Order {{ $order->order_number }}</h2>
      <div class="row">
        <div class="col-lg-3">
          @include('frontend.partials.account-nav')
        </div>
        <div class="col-lg-9">
          <div class="order-info mb-4">
            <div><span>Date</span><strong>{{ ($order->placed_at ?? $order->created_at)->format('d M Y, h:i A') }}</strong></div>
            <div><span>Status</span><strong><span class="order-status order-status--{{ $order->status }}">{{ $order->status_label }}</span></strong></div>
            <div><span>Payment</span><strong>{{ $order->payment_label }} · {{ ucfirst($order->payment_status) }}</strong></div>
            <div><span>Total</span><strong>{{ \App\Models\Product::money($order->total) }}</strong></div>
          </div>

          @if ($reached !== false)
            <div class="order-steps mb-4">
              @foreach ($flow as $key => $label)
                <div class="order-steps__item {{ $loop->index <= $reached ? 'is-done' : '' }}">
                  <span></span>{{ $label }}
                </div>
              @endforeach
            </div>
          @elseif ($order->status === 'payment_failed')
            <div class="alert alert-warning small">
              Is order ka payment nahi hua.
              <a href="{{ route('payment.show', $order->order_number) }}">Dobara pay karein</a>
            </div>
          @endif

          {{-- Shipment tracking (Shiprocket) --}}
          <div class="order-box mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
              <h5 class="order-box__title mb-0 border-0 p-0">Shipment</h5>
              @if ($order->shiprocket_shipment_id)
                <form method="POST" action="{{ route('account.orders.track', $order->order_number) }}">
                  @csrf
                  <button class="btn-store-outline btn-sm-store"><i class="fa fa-refresh"></i> Refresh Tracking</button>
                </form>
              @endif
            </div>
            @if ($order->awb_code)
              <div class="small mt-2">
                Courier: <strong>{{ $order->courier_name }}</strong> · AWB: <strong>{{ $order->awb_code }}</strong>
                @if ($order->tracking_status) · Status: <strong>{{ $order->tracking_status }}</strong>@endif
                @if (! empty($track['edd'])) · Expected: <strong>{{ $track['edd'] }}</strong>@endif
                @if (! empty($track['track_url']))
                  · <a href="{{ $track['track_url'] }}" target="_blank" rel="noopener">Track on courier site</a>
                @endif
              </div>
              @if (! empty($track['activities']))
                <ul class="track-list mt-3">
                  @foreach ($track['activities'] as $a)
                    <li>
                      <strong>{{ $a['activity'] ?? ($a['sr-status-label'] ?? '') }}</strong>
                      <span>{{ $a['location'] ?? '' }} · {{ $a['date'] ?? '' }}</span>
                    </li>
                  @endforeach
                </ul>
              @endif
            @else
              <div class="small text-secondary mt-2">
                {{ in_array($order->status, ['cancelled', 'payment_failed']) ? 'Is order ka shipment nahi hoga.' : 'Order pack ho raha hai. Courier assign hote hi tracking yahan dikhegi.' }}
              </div>
            @endif
          </div>

          <div class="mb-4">
            @include('frontend.partials.order-items', ['order' => $order])
          </div>

          <div class="row g-3">
            <div class="col-md-4">
              <div class="order-box h-100">
                <h6>Billing Address</h6>
                <div class="small">
                  <strong>{{ $order->billing_address['name'] ?? '' }}</strong> · {{ $order->billing_address['phone'] ?? '' }}<br>
                  {{ \App\Models\Order::formatAddress($order->billing_address) }}
                  @if ($order->gstin)<br>GSTIN: {{ $order->gstin }}@endif
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="order-box h-100">
                <h6>Shipping Address</h6>
                <div class="small">
                  <strong>{{ $order->shipping_address['name'] ?? '' }}</strong> · {{ $order->shipping_address['phone'] ?? '' }}<br>
                  {{ \App\Models\Order::formatAddress($order->shipping_address) }}
                </div>
              </div>
            </div>
            <div class="col-md-4">
              @include('frontend.partials.order-totals', ['order' => $order])
            </div>
          </div>

          <a href="{{ route('account.orders') }}" class="btn-store-outline mt-4">← All Orders</a>
        </div>
      </div>
    </section>
  </main>
@endsection
