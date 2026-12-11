@extends('admin.layouts.layout')

@section('title', 'Orders')

@php
    $money = fn ($v) => \App\Models\Product::money($v);
    $badge = [
        'pending' => 'bg-secondary', 'placed' => 'bg-primary', 'confirmed' => 'bg-info', 'shipped' => 'bg-warning',
        'delivered' => 'bg-success', 'cancelled' => 'bg-danger', 'payment_failed' => 'bg-danger',
    ];
@endphp

@section('content')
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Orders <span class="text-tiny">({{ $orders->total() }})</span></h3>
        <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
            <li><a href="{{ route('admin.dashboard') }}"><div class="text-tiny">Dashboard</div></a></li>
            <li><i class="icon-chevron-right"></i></li>
            <li><div class="text-tiny">Orders</div></li>
        </ul>
    </div>

    <div class="order-stats mb-20">
        <div class="wg-box"><div class="text-tiny">Total Orders</div><h4>{{ $stats['total'] }}</h4></div>
        <div class="wg-box"><div class="text-tiny">New (Placed)</div><h4>{{ $stats['placed'] }}</h4></div>
        <div class="wg-box"><div class="text-tiny">Shipped</div><h4>{{ $stats['shipped'] }}</h4></div>
        <div class="wg-box"><div class="text-tiny">Paid Revenue</div><h4>{{ $money($stats['revenue']) }}</h4></div>
    </div>

    <div class="wg-box mb-20">
        <form method="GET" action="{{ route('admin.orders') }}" class="order-filters">
            <div class="filter-grid">
                <fieldset>
                    <div class="body-title mb-10">Search</div>
                    <input type="text" name="q" placeholder="Order no, name, email, phone, AWB" value="{{ request('q') }}">
                </fieldset>
                <fieldset>
                    <div class="body-title mb-10">Status</div>
                    <div class="select">
                        <select name="status">
                            <option value="">All</option>
                            @foreach (\App\Models\Order::STATUSES as $key => $label)
                                <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </fieldset>
                <fieldset>
                    <div class="body-title mb-10">Payment Method</div>
                    <div class="select">
                        <select name="payment_method">
                            <option value="">All</option>
                            <option value="razorpay" {{ request('payment_method') === 'razorpay' ? 'selected' : '' }}>Razorpay</option>
                            <option value="cod" {{ request('payment_method') === 'cod' ? 'selected' : '' }}>COD</option>
                        </select>
                    </div>
                </fieldset>
                <fieldset>
                    <div class="body-title mb-10">Payment Status</div>
                    <div class="select">
                        <select name="payment_status">
                            <option value="">All</option>
                            @foreach (['pending', 'paid', 'failed', 'refunded'] as $s)
                                <option value="{{ $s }}" {{ request('payment_status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                </fieldset>
                <fieldset>
                    <div class="body-title mb-10">From</div>
                    <input type="date" name="from" value="{{ request('from') }}">
                </fieldset>
                <fieldset>
                    <div class="body-title mb-10">To</div>
                    <input type="date" name="to" value="{{ request('to') }}">
                </fieldset>
            </div>
            <div class="flex items-center gap10 mt-20">
                <button type="submit" class="tf-button style-1"><i class="icon-filter"></i>Apply Filters</button>
                <a href="{{ route('admin.orders') }}" class="tf-button style-2">Reset</a>
            </div>
        </form>
    </div>

    <div class="wg-box">
        <div class="wg-table table-all-user">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Order No</th>
                            <th>Customer</th>
                            <th class="text-center">Phone</th>
                            <th class="text-center">Items</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">Payment</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Shipment</th>
                            <th class="text-center">Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.details', $order->id) }}" class="body-title-2">{{ $order->order_number }}</a></td>
                                <td>
                                    {{ $order->billing_address['name'] ?? $order->user?->name }}
                                    <div class="text-tiny">{{ $order->customer_email }}</div>
                                </td>
                                <td class="text-center">{{ $order->customer_phone }}</td>
                                <td class="text-center">{{ $order->items_count }}</td>
                                <td class="text-center">{{ $money($order->total) }}</td>
                                <td class="text-center">
                                    {{ $order->payment_method === 'cod' ? 'COD' : 'Razorpay' }}
                                    <div class="text-tiny">{{ ucfirst($order->payment_status) }}</div>
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $badge[$order->status] ?? 'bg-secondary' }}">{{ $order->status_label }}</span>
                                </td>
                                <td class="text-center">
                                    @if ($order->awb_code)
                                        <div class="text-tiny">{{ $order->courier_name }}</div>{{ $order->awb_code }}
                                    @elseif ($order->shiprocket_order_id)
                                        <span class="text-tiny">On Shiprocket</span>
                                    @elseif ($order->shiprocket_error)
                                        <span class="text-tiny text-danger" title="{{ $order->shiprocket_error }}">Not pushed</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-center">{{ $order->created_at->format('d M Y, h:i A') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.orders.details', $order->id) }}" title="View">
                                        <div class="list-icon-function view-icon"><div class="item eye"><i class="icon-eye"></i></div></div>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="text-center">Koi order nahi mila.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="divider"></div>
        <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .order-filters .filter-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; }
        .order-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; }
        .badge { font-size: 12px; padding: 5px 10px; }
    </style>
@endpush
