@extends('admin.layouts.layout')

@section('title', 'Order ' . $order->order_number)

@php
    $money = fn ($v) => \App\Models\Product::money($v);
    $track = $order->tracking_data ?? [];
    $addr = fn ($a) => '<strong>' . e($a['name'] ?? '') . '</strong> · ' . e($a['phone'] ?? '') . '<br>' . e(\App\Models\Order::formatAddress($a));
@endphp

@section('content')
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Order {{ $order->order_number }}</h3>
        <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
            <li><a href="{{ route('admin.dashboard') }}"><div class="text-tiny">Dashboard</div></a></li>
            <li><i class="icon-chevron-right"></i></li>
            <li><a href="{{ route('admin.orders') }}"><div class="text-tiny">Orders</div></a></li>
            <li><i class="icon-chevron-right"></i></li>
            <li><div class="text-tiny">{{ $order->order_number }}</div></li>
        </ul>
    </div>

    @foreach (['success' => 'alert-success', 'error' => 'alert-danger'] as $key => $class)
        @if (session($key))
            <div class="alert {{ $class }} alert-dismissible fade show" role="alert">
                {{ session($key) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    @endforeach

    <div class="od-grid mb-20">
        {{-- Summary + status update --}}
        <div class="wg-box">
            <h5>Order Summary</h5>
            <table class="table table-bordered mb-0">
                <tr><th>Order Date</th><td>{{ $order->created_at->format('d M Y, h:i A') }}</td></tr>
                <tr><th>Status</th><td>{{ $order->status_label }}</td></tr>
                <tr><th>Payment</th><td>{{ $order->payment_label }} · <strong>{{ ucfirst($order->payment_status) }}</strong>
                    @if ($order->paid_at)<div class="text-tiny">Paid at {{ $order->paid_at->format('d M Y, h:i A') }}</div>@endif</td></tr>
                @if ($order->razorpay_payment_id)
                    <tr><th>Razorpay Payment ID</th><td>{{ $order->razorpay_payment_id }}</td></tr>
                @endif
                @if ($order->razorpay_order_id)
                    <tr><th>Razorpay Order ID</th><td>{{ $order->razorpay_order_id }}</td></tr>
                @endif
                <tr><th>Customer</th><td>{{ $order->user?->name ?? '-' }}<div class="text-tiny">{{ $order->customer_email }} · {{ $order->customer_phone }}</div></td></tr>
                @if ($order->gstin)<tr><th>GSTIN</th><td>{{ $order->gstin }}</td></tr>@endif
                @if ($order->notes)<tr><th>Notes</th><td>{{ $order->notes }}</td></tr>@endif
            </table>

            <form method="POST" action="{{ route('admin.orders.status', $order->id) }}" class="od-status mt-20">
                @csrf @method('PUT')
                <fieldset>
                    <div class="body-title mb-10">Order Status</div>
                    <div class="select">
                        <select name="status">
                            @foreach (\App\Models\Order::STATUSES as $key => $label)
                                <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </fieldset>
                <fieldset>
                    <div class="body-title mb-10">Payment Status</div>
                    <div class="select">
                        <select name="payment_status">
                            @foreach (['pending', 'paid', 'failed', 'refunded'] as $s)
                                <option value="{{ $s }}" {{ $order->payment_status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                </fieldset>
                <button type="submit" class="tf-button style-1">Update</button>
            </form>
        </div>

        {{-- Shiprocket --}}
        <div class="wg-box">
            <h5>Shipment (Shiprocket)</h5>
            <table class="table table-bordered mb-0">
                <tr><th>Shiprocket Order ID</th><td>{{ $order->shiprocket_order_id ?? '-' }}</td></tr>
                <tr><th>Shipment ID</th><td>{{ $order->shiprocket_shipment_id ?? '-' }}</td></tr>
                <tr><th>Courier</th><td>{{ $order->courier_name ?? '-' }}</td></tr>
                <tr><th>AWB</th><td>{{ $order->awb_code ?? '-' }}</td></tr>
                <tr><th>Tracking Status</th><td>{{ $order->tracking_status ?? '-' }}
                    @if (! empty($track['edd']))<div class="text-tiny">EDD: {{ $track['edd'] }}</div>@endif
                    @if (! empty($track['track_url']))<div><a href="{{ $track['track_url'] }}" target="_blank" rel="noopener">Track link</a></div>@endif
                </td></tr>
            </table>
            @if ($order->shiprocket_error && ! $order->shiprocket_order_id)
                <div class="alert alert-danger mt-10 mb-0"><strong>Error:</strong> {{ $order->shiprocket_error }}</div>
            @endif
            <div class="flex gap10 mt-20 flex-wrap">
                @if (! $order->shiprocket_order_id && ! in_array($order->status, ['pending', 'payment_failed', 'cancelled']))
                    <form method="POST" action="{{ route('admin.orders.shiprocket', $order->id) }}">@csrf
                        <button type="submit" class="tf-button style-1">{{ $order->shiprocket_error ? 'Retry' : 'Push' }} to Shiprocket</button>
                    </form>
                @endif
                @if ($order->shiprocket_shipment_id)
                    <form method="POST" action="{{ route('admin.orders.track', $order->id) }}">@csrf
                        <button type="submit" class="tf-button style-2">Refresh Tracking</button>
                    </form>
                @endif
            </div>
            <p class="text-tiny mt-10">
                Courier assign / pickup Shiprocket panel se karein. Uske baad "Refresh Tracking" se AWB aur status yahan aa jayega.
            </p>
        </div>
    </div>

    <div class="wg-box mb-20">
        <div class="flex items-center justify-between gap10 flex-wrap">
            <h5>Ordered Items</h5>
            <a class="tf-button style-2" href="{{ route('admin.orders') }}">Back</a>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th class="text-center">Code</th>
                        <th class="text-center">Unit Price (excl. GST)</th>
                        <th class="text-center">Unit Price (incl. GST)</th>
                        <th class="text-center">Qty</th>
                        <th class="text-center">GST</th>
                        <th class="text-center">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="pname">
                                <div class="image">
                                    <img src="{{ $item->image_url ?? asset('frontend/assets/images/products/product_0.jpg') }}" alt="" class="image">
                                </div>
                                <div class="name">
                                    @if ($item->product?->slug)
                                        <a href="{{ route('product.details', $item->product->slug) }}" target="_blank" class="body-title-2">{{ $item->product_name }}</a>
                                    @else
                                        <span class="body-title-2">{{ $item->product_name }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">{{ $item->product_code ?? '-' }}</td>
                            <td class="text-center">{{ $money($item->unit_price_excl) }}</td>
                            <td class="text-center">{{ $money($item->unit_price) }}</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-center">{{ $money($item->tax_amount) }}</td>
                            <td class="text-center">{{ $money($item->total) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="od-grid mb-20">
        <div class="wg-box">
            <h5>Billing Address</h5>
            <p>{!! $addr($order->billing_address) !!}</p>
        </div>
        <div class="wg-box">
            <h5>Shipping Address</h5>
            <p>{!! $addr($order->shipping_address) !!}</p>
        </div>
    </div>

    <div class="wg-box">
        <h5>Totals</h5>
        <table class="table table-bordered mb-0">
            <tr><th>Subtotal (excl. GST)</th><td>{{ $money($order->subtotal) }}</td></tr>
            <tr><th>GST</th><td>{{ $money($order->tax_amount) }}</td></tr>
            <tr><th>Shipping</th><td>{{ $order->shipping_charge > 0 ? $money($order->shipping_charge) : 'Free' }}</td></tr>
            <tr><th>Total</th><td><strong>{{ $money($order->total) }}</strong></td></tr>
        </table>
    </div>
@endsection

@push('styles')
    <style>
        .od-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 20px; }
        .od-status { display: grid; grid-template-columns: 1fr 1fr auto; gap: 16px; align-items: end; }
        .wg-box h5 { margin-bottom: 10px; }
    </style>
@endpush
