{{-- Customer ke orders ki list. Use: @include('frontend.partials.orders-table', ['orders' => $orders]) --}}
@if ($orders->isEmpty())
    <div class="border rounded p-4 text-center text-secondary">
        Abhi tak koi order nahi. <a href="{{ route('shop') }}">Shopping shuru karein</a>
    </div>
@else
    <div class="table-responsive">
        <table class="table cart-tbl align-middle">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="text-center">Items</th>
                    <th class="text-end">Total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->order_number }}</td>
                        <td class="text-nowrap">{{ $order->created_at->format('d M Y') }}</td>
                        <td><span class="order-status order-status--{{ $order->status }}">{{ $order->status_label }}</span></td>
                        <td class="text-center">{{ $order->items_count }}</td>
                        <td class="text-end text-nowrap">{{ \App\Models\Product::money($order->total) }}</td>
                        <td class="text-end">
                            <a href="{{ route('account.orders.details', $order->order_number) }}" class="btn-store-outline btn-sm-store">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
