@extends('frontend.layouts.layout')

@section('title', $currentCategory?->categoryname ?? ($singleBrand ? $singleBrand->brandname . ' Products' : (request('q') ? 'Search: ' . request('q') : 'Shop')))

@section('content')
  @php
    $title = $currentCategory?->categoryname
        ?? ($singleBrand ? $singleBrand->brandname . ' Products'
        : (request('q') ? 'Search results for "' . request('q') . '"' : 'All Products'));
    $checked = fn ($key, $slug) => in_array($slug, $selected[$key]) ? 'checked' : '';
    // Category link, baaki lage filters ke saath
    $categoryUrl = fn ($slug) => route('shop.category', array_merge(['slug' => $slug], request()->except('page', 'category')));
  @endphp

  <main class="pt-90">
    <div class="container">
      {{-- Breadcrumb --}}
      <div class="store-breadcrumb">
        <a href="{{ route('index') }}">Home</a> /
        <a href="{{ route('shop') }}">Shop</a>
        @foreach ($breadcrumbs as $crumb)
          / @if ($loop->last) <span>{{ $crumb->categoryname }}</span>
            @else <a href="{{ route('shop.category', $crumb->categoryslug) }}">{{ $crumb->categoryname }}</a> @endif
        @endforeach
      </div>

      <div class="shop-wrap pb-5">
        {{-- ================= Sidebar (GET form) ================= --}}
        <aside class="shop-side">
          <form method="GET" action="{{ $formAction }}" id="shop-filter-form">
            {{-- Search bana rahe --}}
            @if (request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif

            <div class="shop-side__box">
              <h6>Categories</h6>
              <div class="shop-side__body">
                <ul class="list-unstyled mb-0 shop-side__cats">
                  @if ($currentCategory)
                    <li>
                      <a href="{{ $currentCategory->parent ? $categoryUrl($currentCategory->parent->categoryslug) : route('shop', request()->except('page', 'category')) }}">
                        &larr; {{ $currentCategory->parent?->categoryname ?? 'All categories' }}
                      </a>
                    </li>
                    <li><span class="is-current">{{ $currentCategory->categoryname }}</span></li>
                  @endif
                  @foreach ($sidebarCategories as $category)
                    <li>
                      <a href="{{ $categoryUrl($category->categoryslug) }}"
                        class="{{ $currentCategory ? 'ps-2' : '' }}">{{ $category->categoryname }}</a>
                      <span>{{ number_format($category->products_total) }}</span>
                    </li>
                  @endforeach
                </ul>
              </div>
            </div>

            @if ($brands->isNotEmpty())
              <div class="shop-side__box">
                <h6>Brand</h6>
                <div class="shop-side__body">
                  <input type="text" class="shop-side__search" placeholder="Search brand...">
                  @foreach ($brands as $brand)
                    <div class="form-check">
                      <input class="form-check-input js-auto-submit" type="checkbox" name="brand[]" value="{{ $brand->brandslug }}"
                        id="brand-{{ $brand->id }}" {{ $checked('brand', $brand->brandslug) }}>
                      <label class="form-check-label" for="brand-{{ $brand->id }}">
                        <span>{{ $brand->brandname }}</span><span>{{ number_format($brand->products_count) }}</span>
                      </label>
                    </div>
                  @endforeach
                </div>
              </div>
            @endif

            <div class="shop-side__box">
              <h6>Price (₹)</h6>
              <div class="shop-side__body">
                <div class="d-flex gap-2">
                  <input type="number" min="0" name="min_price" class="form-control form-control-sm" placeholder="Min" value="{{ request('min_price') }}">
                  <input type="number" min="0" name="max_price" class="form-control form-control-sm" placeholder="Max" value="{{ request('max_price') }}">
                </div>
                <button type="submit" class="btn-store w-100 mt-2 py-1">Apply</button>
              </div>
            </div>

            <div class="shop-side__box">
              <h6>Availability</h6>
              <div class="shop-side__body">
                <div class="form-check">
                  <input class="form-check-input js-auto-submit" type="checkbox" name="in_stock" value="1" id="in-stock"
                    {{ request()->boolean('in_stock') ? 'checked' : '' }}>
                  <label class="form-check-label" for="in-stock"><span>In stock only</span></label>
                </div>
              </div>
            </div>

            @foreach (['color' => [$colors, 'colorname', 'Color', 'colorslug'], 'size' => [$sizes, 'sizename', 'Size', 'sizeslug']] as $key => [$items, $nameField, $label, $slugField])
              @if ($items->isNotEmpty())
                <div class="shop-side__box">
                  <h6>{{ $label }}</h6>
                  <div class="shop-side__body">
                    @foreach ($items as $item)
                      <div class="form-check">
                        <input class="form-check-input js-auto-submit" type="checkbox" name="{{ $key }}[]" value="{{ $item->$slugField }}"
                          id="{{ $key }}-{{ $item->id }}" {{ $checked($key, $item->$slugField) }}>
                        <label class="form-check-label" for="{{ $key }}-{{ $item->id }}"><span>{{ $item->$nameField }}</span></label>
                      </div>
                    @endforeach
                  </div>
                </div>
              @endif
            @endforeach
          </form>
        </aside>

        {{-- ================= Products ================= --}}
        <section>
          <div class="shop-title mb-3">
            <h1>{{ $title }}</h1>
            <span class="text-secondary">{{ number_format($products->total()) }} products found</span>
          </div>

          {{-- Sub-categories (category chuni ho to) --}}
          @if ($currentCategory && $sidebarCategories->isNotEmpty())
            <div class="subcat-chips">
              @foreach ($sidebarCategories as $category)
                <a href="{{ route('shop.category', $category->categoryslug) }}">
                  {{ $category->categoryname }}<span>({{ number_format($category->products_total) }})</span>
                </a>
              @endforeach
            </div>
          @endif

          {{-- Lage hue filters --}}
          @if ($activeFilters)
            <div class="filter-chips">
              @foreach ($activeFilters as $chip)
                <a href="{{ $chip['url'] }}" class="filter-chip">{{ $chip['label'] }} &times;</a>
              @endforeach
              <a href="{{ $currentCategory ? route('shop.category', $currentCategory->categoryslug) : route('shop') }}" class="filter-chip">Clear all</a>
            </div>
          @endif

          {{-- Toolbar (sort aur per page bhi isi filter form ka hissa hain: form="shop-filter-form") --}}
          <div class="shop-toolbar">
            <button type="button" class="btn-store-outline py-1 d-lg-none js-toggle-filters"><i class="fa fa-filter"></i> Filters</button>
            <div class="d-flex align-items-center gap-2">
              <label for="sort-select" class="text-secondary small mb-0">Sort by</label>
              <select id="sort-select" name="sort" form="shop-filter-form" class="js-auto-submit">
                @foreach (['latest' => 'Newest first', 'price_low' => 'Price: Low to High', 'price_high' => 'Price: High to Low', 'discount' => 'Discount: High to Low', 'name' => 'Name: A to Z', 'name_desc' => 'Name: Z to A'] as $key => $label)
                  <option value="{{ $key }}" {{ request('sort', 'latest') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
              </select>
            </div>
            <div class="d-flex align-items-center gap-3">
              <div class="d-flex align-items-center gap-2">
                <label for="per-page" class="text-secondary small mb-0">Show</label>
                <select id="per-page" name="per_page" form="shop-filter-form" class="js-auto-submit">
                  @foreach ([12, 24, 48] as $n)
                    <option value="{{ $n }}" {{ (int) request('per_page', 24) === $n ? 'selected' : '' }}>{{ $n }}</option>
                  @endforeach
                </select>
              </div>
              <div class="view-toggle d-none d-md-flex">
                <button type="button" data-view="grid" title="Grid view"><i class="fa fa-th"></i></button>
                <button type="button" data-view="list" title="List view"><i class="fa fa-list"></i></button>
              </div>
            </div>
          </div>

          <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3" id="products-grid">
            @forelse ($products as $product)
              @include('frontend.partials.product-card', ['product' => $product, 'class' => 'col'])
            @empty
              <div class="col-12 w-100 text-center py-5">
                <h5>Koi product nahi mila</h5>
                <p class="text-secondary">Filters kam karke dekho.</p>
                <a href="{{ route('shop') }}" class="btn-store">Saare products dekho</a>
              </div>
            @endforelse
          </div>

          {{-- Pagination --}}
          @if ($products->hasPages())
            @php
              $current = $products->currentPage();
              $last = $products->lastPage();
              $start = max(1, $current - 2);
              $end = min($last, $current + 2);
            @endphp
            <nav class="store-pagination" aria-label="Pages">
              @unless ($products->onFirstPage())<a href="{{ $products->previousPageUrl() }}">&laquo; Prev</a>@endunless
              @if ($start > 1)
                <a href="{{ $products->url(1) }}">1</a>
                @if ($start > 2)<span>…</span>@endif
              @endif
              @for ($page = $start; $page <= $end; $page++)
                @if ($page === $current)<span class="is-active">{{ $page }}</span>
                @else<a href="{{ $products->url($page) }}">{{ $page }}</a>@endif
              @endfor
              @if ($end < $last)
                @if ($end < $last - 1)<span>…</span>@endif
                <a href="{{ $products->url($last) }}">{{ $last }}</a>
              @endif
              @if ($products->hasMorePages())<a href="{{ $products->nextPageUrl() }}">Next &raquo;</a>@endif
            </nav>
          @endif
        </section>
      </div>
    </div>
  </main>
@endsection
