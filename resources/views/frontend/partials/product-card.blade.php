{{--
    Product card. Use:
      @include('frontend.partials.product-card', ['product' => $product])
      @include('frontend.partials.product-card', ['product' => $p, 'class' => 'swiper-slide'])
    $product pe brand aur category eager-load karke bhejo (N+1 query se bachne ke liye).
--}}
@php
    $url = route('product.details', $product->slug);
    $money = fn ($v) => \App\Models\Product::money($v);
@endphp

<div class="{{ $class ?? '' }}">
    <div class="pcard">
        @if ($product->has_discount && $product->discount_off_percentage >= 1)
            <span class="pcard__badge">{{ round($product->discount_off_percentage) }}% OFF</span>
        @endif
        @php $inWishlist = isset(app('wishlist.ids')[$product->id]); @endphp
        <form method="POST" action="{{ route('wishlist.toggle') }}" class="js-wishlist-form">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <button type="submit" class="pcard__wl {{ $inWishlist ? 'is-active' : '' }}"
                title="{{ $inWishlist ? 'Remove from Wishlist' : 'Add to Wishlist' }}" aria-label="Wishlist">
                <i class="fa {{ $inWishlist ? 'fa-heart' : 'fa-heart-o' }}"></i>
            </button>
        </form>

        <a href="{{ $url }}" class="pcard__img">
            <img loading="lazy" src="{{ $product->image_url ?? asset('frontend/assets/images/products/product_0.jpg') }}"
                alt="{{ $product->name }}">
        </a>

        <div class="pcard__body">
            @if ($product->brand)
                <div class="pcard__brand">{{ $product->brand->brandname }}</div>
            @endif
            <h6 class="pcard__title"><a href="{{ $url }}" title="{{ $product->name }}">{{ $product->name }}</a></h6>
            @if ($product->product_code)
                <div class="pcard__code">Code: {{ $product->product_code }}</div>
            @endif
            <p class="pcard__desc small text-secondary d-none mb-2">
                {{ \Illuminate\Support\Str::limit($product->short_description ?: $product->specification, 180) }}
            </p>

            <div class="pcard__price">
                @if ($product->price_excl_gst)
                    {{-- GST ke bina price bada, GST ke saath chhota --}}
                    <span class="pcard__sale">{{ $money($product->price_excl_gst) }}</span>
                    <span class="pcard__gst">+ GST</span>
                @elseif ($product->price > 0)
                    <span class="pcard__sale">{{ $money($product->price) }}</span>
                @else
                    <span class="pcard__sale">Price on request</span>
                @endif
            </div>
            @if ($product->price > 0)
                <div class="pcard__sub">
                    @if ($product->price_excl_gst)<span>{{ $money($product->price) }} incl. GST</span>@endif
                    @if ($product->has_discount)<span class="pcard__mrp">MRP {{ $money($product->mrp) }}</span>@endif
                </div>
            @endif
            <div class="pcard__stock {{ $product->in_stock > 0 ? 'in' : 'out' }}">
                {{ $product->in_stock > 0 ? 'In stock' : 'Out of stock' }}
                @if ($product->min_order_qty > 1)
                    <span class="text-secondary">· MOQ {{ $product->min_order_qty }}</span>
                @endif
            </div>

            <div class="pcard__actions">
                <a href="{{ $url }}" class="btn-store-outline pcard__btn">View Details</a>
                @if ($product->price > 0 && $product->in_stock > 0)
                    <form method="POST" action="{{ route('cart.add') }}" class="js-cart-form">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button type="submit" class="btn-store pcard__cart" title="Add to Cart" aria-label="Add to Cart">
                            <i class="fa fa-shopping-cart"></i>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
