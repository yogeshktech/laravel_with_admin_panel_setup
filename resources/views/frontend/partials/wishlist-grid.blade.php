{{-- Wishlist ke products. Use: @include('frontend.partials.wishlist-grid', ['items' => $items]) --}}
@if ($items->isEmpty())
    <div class="text-center py-5">
        <i class="fa fa-heart-o fa-3x text-secondary mb-3"></i>
        <h5>Wishlist khaali hai</h5>
        <p class="text-secondary">Product pe <i class="fa fa-heart-o"></i> daba ke yahan save karein.</p>
        <a href="{{ route('shop') }}" class="btn-store">Browse Products</a>
    </div>
@else
    <div class="row row-cols-2 row-cols-md-3 {{ $cols ?? 'row-cols-xl-4' }} g-3">
        @foreach ($items as $product)
            @include('frontend.partials.product-card', ['product' => $product, 'class' => 'col'])
        @endforeach
    </div>
@endif
