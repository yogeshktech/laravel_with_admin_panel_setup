{{-- Order ke items ki table. Use: @include('frontend.partials.order-items', ['order' => $order]) --}}
@php $money = fn ($v) => \App\Models\Product::money($v); @endphp
<div class="table-responsive">
    <table class="table cart-tbl align-middle mb-0">
        <thead>
            <tr>
                <th colspan="2">Product</th>
                <th class="text-end">Price</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td style="width:70px">
                        <img src="{{ $item->image_url ?? asset('frontend/assets/images/products/product_0.jpg') }}" alt="" class="cart-tbl__img">
                    </td>
                    <td>
                        @if ($item->product?->slug)
                            <a href="{{ route('product.details', $item->product->slug) }}" class="cart-tbl__name">{{ $item->product_name }}</a>
                        @else
                            <span class="cart-tbl__name">{{ $item->product_name }}</span>
                        @endif
                        @if ($item->product_code)<div class="small text-secondary">Code: {{ $item->product_code }}</div>@endif
                    </td>
                    <td class="text-end text-nowrap">{{ $money($item->unit_price) }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-end text-nowrap fw-semibold">{{ $money($item->total) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
