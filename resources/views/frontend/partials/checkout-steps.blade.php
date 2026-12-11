{{-- Use: @include('frontend.partials.checkout-steps', ['step' => 1]) --}}
@php
    $steps = [
        1 => ['Shopping Bag', 'Manage Your Items List', route('cart')],
        2 => ['Billing & Shipping', 'Address and Payment', $step >= 2 && $step < 3 ? route('checkout') : null],
        3 => ['Confirmation', 'Your Order Is Placed', null],
    ];
@endphp
<div class="checkout-steps">
    @foreach ($steps as $n => [$title, $sub, $url])
        <a @if ($url) href="{{ $url }}" @endif class="checkout-steps__item {{ $step >= $n ? 'active' : '' }}">
            <span class="checkout-steps__item-number">0{{ $n }}</span>
            <span class="checkout-steps__item-title">
                <span>{{ $title }}</span>
                <em>{{ $sub }}</em>
            </span>
        </a>
    @endforeach
</div>
