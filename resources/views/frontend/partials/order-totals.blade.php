{{--
    Order ka hisaab box.
    Use: @include('frontend.partials.order-totals', ['totals' => $totals])         (cart: Cart::totals())
         @include('frontend.partials.order-totals', ['order' => $order])            (bana hua order)
--}}
@php
    $money = fn ($v) => \App\Models\Product::money($v);
    if (isset($order)) {
        $totals = [
            'subtotal' => $order->subtotal, 'tax' => $order->tax_amount,
            'shipping' => $order->shipping_charge, 'grand_total' => $order->total,
        ];
    }
@endphp
<div class="order-box">
    <h5 class="order-box__title">{{ $title ?? 'Order Summary' }}</h5>
    <div class="order-box__row"><span>Subtotal (excl. GST)</span><span>{{ $money($totals['subtotal']) }}</span></div>
    <div class="order-box__row"><span>GST</span><span>{{ $money($totals['tax']) }}</span></div>
    <div class="order-box__row">
        <span>Shipping</span>
        <span>{{ $totals['shipping'] > 0 ? $money($totals['shipping']) : 'Free' }}</span>
    </div>
    <div class="order-box__row order-box__total"><span>Total</span><span>{{ $money($totals['grand_total']) }}</span></div>
    @if (! isset($order) && config('shop.free_shipping_above') > 0 && $totals['shipping'] > 0)
        <div class="small text-secondary mt-2">
            {{ $money(config('shop.free_shipping_above')) }} se upar ke order pe shipping free.
        </div>
    @endif
</div>
