@extends('frontend.layouts.layout')

@php
    // Product carousel ki common settings (theme ka swiper JS isse padhta hai)
    $carousel = json_encode([
        'autoplay' => false,
        'slidesPerView' => 5,
        'slidesPerGroup' => 1,
        'spaceBetween' => 16,
        'loop' => false,
        'breakpoints' => [
            '320' => ['slidesPerView' => 2, 'spaceBetween' => 10],
            '768' => ['slidesPerView' => 3, 'spaceBetween' => 14],
            '1200' => ['slidesPerView' => 5, 'spaceBetween' => 16],
        ],
    ]);
@endphp

@section('content')
  <main class="pt-90">
    <div class="container">

      {{-- ============ Banner slider (Admin > All Slider) ============ --}}
      @if ($sliders->isNotEmpty())
        <section class="store-section pb-3">
          <div class="swiper-container js-swiper-slider home-banner" data-settings='{{ json_encode([
              "autoplay" => ["delay" => 5000], "slidesPerView" => 1, "loop" => $sliders->count() > 1,
              "pagination" => ["el" => ".home-banner .swiper-pagination", "type" => "bullets", "clickable" => true],
          ]) }}'>
            <div class="swiper-wrapper">
              @foreach ($sliders as $slide)
                @php
                  $slideImg = trim(explode(',', (string) $slide->slideimage)[0]);
                  $slideSrc = \Illuminate\Support\Str::startsWith($slideImg, 'http') ? $slideImg : asset('storage/' . $slideImg);
                @endphp
                <div class="swiper-slide">
                  <a href="{{ $slide->link ?: route('shop') }}" class="home-banner__slide">
                    <img src="{{ $slideSrc }}" alt="{{ $slide->title }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                    <div class="home-banner__text">
                      @if ($slide->tagline)<span>{{ $slide->tagline }}</span>@endif
                      <h2>{{ $slide->title }}</h2>
                      @if ($slide->subtitle)<p>{{ $slide->subtitle }}</p>@endif
                    </div>
                  </a>
                </div>
              @endforeach
            </div>
            <div class="swiper-pagination"></div>
          </div>
        </section>
      @endif

      {{-- ============ Hero ============ --}}
      <section class="store-section pb-3">
        <div class="store-hero">
          <div class="row align-items-center">
            <div class="col-lg-7">
              <h1>{{ $site['hero_title'] }}</h1>
              @if ($site['hero_subtitle'])<p class="mb-4">{{ $site['hero_subtitle'] }}</p>@endif
              <form action="{{ route('shop') }}" method="GET" class="store-search bg-white mb-4" style="max-width:560px">
                <input type="text" name="q" class="store-search__input" placeholder="Search product name, brand or code...">
                <button type="submit" class="store-search__btn" aria-label="Search">
                  <svg width="18" height="18" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><use href="#icon_search" /></svg>
                </button>
              </form>
              <a href="{{ route('shop') }}" class="btn-store me-2">Shop Now</a>
              <a href="{{ route('contact') }}" class="btn-store-outline">Bulk Enquiry</a>
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0">
              <div class="store-hero__stats d-flex justify-content-around text-center">
                <div><div>{{ number_format($stats['products']) }}+</div><span>Products</span></div>
                <div><div>{{ $stats['brands'] }}+</div><span>Brands</span></div>
                <div><div>{{ $stats['categories'] }}+</div><span>Categories</span></div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {{-- ============ USP strip ============ --}}
      <section class="pb-3">
        <div class="store-usp">
          <div class="store-usp__item"><i class="fa fa-shield"></i><div><strong>100% Genuine</strong><span>Direct from brands</span></div></div>
          <div class="store-usp__item"><i class="fa fa-file-text-o"></i><div><strong>GST Invoice</strong><span>Claim input tax credit</span></div></div>
          <div class="store-usp__item"><i class="fa fa-cubes"></i><div><strong>Bulk Pricing</strong><span>Special rates on large orders</span></div></div>
          <div class="store-usp__item"><i class="fa fa-truck"></i><div><strong>Pan India Delivery</strong><span>Fast &amp; secure shipping</span></div></div>
          <div class="store-usp__item"><i class="fa fa-lock"></i><div><strong>Secure Payment</strong><span>100% safe checkout</span></div></div>
        </div>
      </section>

      {{-- ============ Shop by Category ============ --}}
      @if ($categoryTiles->isNotEmpty())
        <section class="store-section">
          <div class="store-section__head">
            <h2>Shop by Category</h2>
            <a href="{{ route('shop') }}">View all &rarr;</a>
          </div>
          <div class="cat-tiles">
            @foreach ($categoryTiles as $category)
              @php
                $tileImg = trim(explode(',', (string) $category->tile_image)[0]);
                $tileSrc = $tileImg
                    ? (\Illuminate\Support\Str::startsWith($tileImg, 'http') ? $tileImg : asset('storage/' . $tileImg))
                    : asset('frontend/assets/images/products/product_0.jpg');
              @endphp
              <a href="{{ route('shop.category', $category->categoryslug) }}" class="cat-tile">
                <img loading="lazy" src="{{ $tileSrc }}" alt="{{ $category->categoryname }}">
                <div class="cat-tile__name">{{ $category->categoryname }}</div>
                <div class="cat-tile__count">{{ number_format($category->products_total) }} products</div>
              </a>
            @endforeach
          </div>
        </section>
      @endif

      {{-- ============ Top Deals ============ --}}
      @if ($hotDeals->isNotEmpty())
        <section class="store-section">
          <div class="store-section__head">
            <h2>Top Deals <small class="text-secondary fs-6 fw-normal">Biggest discounts right now</small></h2>
            <a href="{{ route('shop', ['sort' => 'discount']) }}">View all &rarr;</a>
          </div>
          <div class="swiper-container js-swiper-slider" data-settings='{{ $carousel }}'>
            <div class="swiper-wrapper">
              @foreach ($hotDeals as $product)
                @include('frontend.partials.product-card', ['product' => $product, 'class' => 'swiper-slide h-auto'])
              @endforeach
            </div>
          </div>
        </section>
      @endif

      {{-- ============ Top Brands ============ --}}
      @if ($brands->isNotEmpty())
        <section class="store-section">
          <div class="store-section__head">
            <h2>Shop by Brand</h2>
            <a href="{{ route('shop') }}">All products &rarr;</a>
          </div>
          <div class="brand-tiles">
            @foreach ($brands as $brand)
              <a href="{{ route('shop.brand', $brand->brandslug) }}" class="brand-tile">
                @if ($brand->brandimage)
                  <img loading="lazy" src="{{ asset('storage/' . $brand->brandimage) }}" alt="{{ $brand->brandname }}">
                @else
                  <strong>{{ $brand->brandname }}</strong>
                @endif
                <span>{{ number_format($brand->products_count) }} products</span>
              </a>
            @endforeach
          </div>
        </section>
      @endif

      {{-- ============ Category-wise products (tabs) ============ --}}
      @if ($categoryTabs->isNotEmpty())
        <section class="store-section">
          <div class="store-section__head">
            <h2>Popular Categories</h2>
          </div>
          <ul class="nav store-tabs mb-4" role="tablist">
            @foreach ($categoryTabs as $category)
              <li class="nav-item" role="presentation">
                <button class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab"
                  data-bs-target="#cat-tab-{{ $category->id }}" type="button" role="tab">{{ $category->categoryname }}</button>
              </li>
            @endforeach
          </ul>
          <div class="tab-content">
            @foreach ($categoryTabs as $category)
              <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="cat-tab-{{ $category->id }}" role="tabpanel">
                <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3">
                  @foreach ($category->tab_products as $product)
                    @include('frontend.partials.product-card', ['product' => $product, 'class' => 'col'])
                  @endforeach
                </div>
                <div class="text-center mt-4">
                  <a href="{{ route('shop.category', $category->categoryslug) }}" class="btn-store-outline">
                    View all {{ number_format($category->products_total) }} products in {{ $category->categoryname }}
                  </a>
                </div>
              </div>
            @endforeach
          </div>
        </section>
      @endif

      {{-- ============ Bulk enquiry CTA ============ --}}
      <section class="store-section">
        <div class="store-cta d-md-flex justify-content-between align-items-center">
          <div>
            <h3 class="mb-1">Buying in bulk for a project or business?</h3>
            <p class="mb-md-0 text-secondary">Share your requirement list and get the best quotation from our team.</p>
          </div>
          <a href="{{ route('contact') }}" class="btn-store">Request a Quote</a>
        </div>
      </section>

      {{-- ============ New Arrivals ============ --}}
      @if ($newArrivals->isNotEmpty())
        <section class="store-section">
          <div class="store-section__head">
            <h2>New Arrivals</h2>
            <a href="{{ route('shop', ['sort' => 'latest']) }}">View all &rarr;</a>
          </div>
          <div class="swiper-container js-swiper-slider" data-settings='{{ $carousel }}'>
            <div class="swiper-wrapper">
              @foreach ($newArrivals as $product)
                @include('frontend.partials.product-card', ['product' => $product, 'class' => 'swiper-slide h-auto'])
              @endforeach
            </div>
          </div>
        </section>
      @endif
    </div>
  </main>
@endsection
