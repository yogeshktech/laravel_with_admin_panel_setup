@extends('frontend.layouts.layout')

@section('title', (string) ($product->meta_title ?: $product->name))
@section('meta_description', $product->meta_description ?: \Illuminate\Support\Str::limit(strip_tags((string) $product->short_description), 160))

@section('content')
  @php
    $money = fn ($v) => \App\Models\Product::money($v);
    $images = $product->images ?: [asset('frontend/assets/images/products/product_0.jpg')];

    // Poori specification table: brand + code + specification + weight/color/size
    $specs = array_merge(
        array_filter([
            $product->brand ? ['label' => 'Brand', 'value' => $product->brand->brandname] : null,
            $product->product_code ? ['label' => 'Product Code', 'value' => $product->product_code] : null,
        ]),
        $product->specification_items,
        array_filter([
            $product->type ? ['label' => 'Type', 'value' => $product->type] : null,
            $product->product_weight ? ['label' => 'Weight', 'value' => $product->product_weight] : null,
            $product->colors->isNotEmpty() ? ['label' => 'Color', 'value' => $product->colors->pluck('colorname')->implode(', ')] : null,
            $product->sizes->isNotEmpty() ? ['label' => 'Size', 'value' => $product->sizes->pluck('sizename')->implode(', ')] : null,
        ])
    );

    $carousel = json_encode([
        'autoplay' => false, 'slidesPerView' => 5, 'spaceBetween' => 16, 'loop' => false,
        'breakpoints' => ['320' => ['slidesPerView' => 2, 'spaceBetween' => 10], '768' => ['slidesPerView' => 3], '1200' => ['slidesPerView' => 5]],
    ]);
    $enquiryUrl = route('contact', ['product' => $product->product_code ?: $product->name]);
  @endphp

  <main class="pt-90">
    <div class="container">
      {{-- Breadcrumb --}}
      <div class="store-breadcrumb">
        <a href="{{ route('index') }}">Home</a>
        @foreach ($breadcrumbs as $crumb)
          / <a href="{{ route('shop.category', $crumb->categoryslug) }}">{{ $crumb->categoryname }}</a>
        @endforeach
        / <span>{{ \Illuminate\Support\Str::limit($product->name, 80) }}</span>
      </div>

      <div class="row g-4 pb-4">
        {{-- ================= 1) Image + enquiry ================= --}}
        <div class="col-lg-4">
          <div class="pd-gallery">
            @if ($product->has_discount && $product->discount_off_percentage >= 1)
              <span class="pcard__badge">{{ round($product->discount_off_percentage) }}% OFF</span>
            @endif
            <div class="pd-gallery__main">
              <img id="pd-main-img" src="{{ $images[0] }}" alt="{{ $product->name }}">
            </div>
            @if (count($images) > 1)
              <div class="pd-gallery__thumbs">
                @foreach ($images as $image)
                  <img src="{{ $image }}" alt="" class="{{ $loop->first ? 'is-active' : '' }}">
                @endforeach
              </div>
            @endif
          </div>
          <a href="{{ $enquiryUrl }}" class="btn-store-outline w-100 text-center mt-3">
            <i class="fa fa-file-text-o"></i> Add to Enquiry
          </a>
        </div>

        {{-- ================= 2) Title + short specification ================= --}}
        <div class="col-lg-5">
          <h1 class="pd-title mt-0">{{ $product->name }}</h1>
          <div class="pd-meta">
            @if ($product->brand)
              <span>Brand: <a href="{{ route('shop.brand', $product->brand->brandslug) }}"><strong>{{ $product->brand->brandname }}</strong></a></span>
            @endif
            @if ($product->product_code)<span>Code: <strong>{{ $product->product_code }}</strong></span>@endif
            @if ($product->category)
              <span>Category: <a href="{{ route('shop.category', $product->category->categoryslug) }}"><strong>{{ $product->category->categoryname }}</strong></a></span>
            @endif
          </div>

          @if ($product->short_description)
            <p class="mb-3">{{ $product->short_description }}</p>
          @endif

          @if ($product->specification_items)
            <h6 class="fw-semibold mb-2">Product Specifications</h6>
            <table class="table table-bordered spec-table mb-2">
              <tbody>
                @foreach (array_slice($product->specification_items, 0, 6) as $item)
                  <tr>
                    @if ($item['label'])<th>{{ $item['label'] }}</th><td>{{ \Illuminate\Support\Str::limit($item['value'], 140) }}</td>
                    @else<td colspan="2">{{ \Illuminate\Support\Str::limit($item['value'], 140) }}</td>@endif
                  </tr>
                @endforeach
              </tbody>
            </table>
            <a href="#more-info" class="small fw-semibold text-uppercase" style="color: var(--store-accent)">View all specification &darr;</a>
          @endif
        </div>

        {{-- ================= 3) Buy box ================= --}}
        <div class="col-lg-3">
          <div class="pd-buybox">
            @if ($product->price > 0)
              @if ($product->price_excl_gst)
                <div class="small text-secondary">{{ $money($product->price) }} incl. of taxes</div>
                <div class="pd-price__sale">{{ $money($product->price_excl_gst) }}</div>
                <div class="small text-secondary mb-1">excl. GST &nbsp;+ GST {{ $money($product->gst_amount) }}</div>
              @else
                <div class="pd-price__sale">{{ $money($product->price) }}</div>
              @endif
              @if ($product->has_discount)
                <div class="mb-2">
                  <span class="pcard__mrp">MRP {{ $money($product->mrp) }}</span>
                  @if ($product->discount_off_percentage >= 1)
                    <span class="pd-off-text">-{{ number_format($product->discount_off_percentage, 2) }}% Off</span>
                  @endif
                </div>
              @endif
            @else
              <div class="pd-price__sale fs-4">Price on request</div>
            @endif

            <div class="mb-3">
              @if ($product->in_stock > 0)
                <span class="pd-stock in">IN STOCK</span>
              @else
                <span class="pd-stock out">OUT OF STOCK</span>
              @endif
            </div>

            <div class="pd-ship mb-3">
              <div><i class="fa fa-cube"></i><strong>Dispatch</strong><span>From our warehouse</span></div>
              <div><i class="fa fa-truck"></i><strong>Delivery</strong><span>Pan India shipping</span></div>
            </div>

            @if ($product->min_order_qty > 1)
              <div class="small text-secondary mb-2">Minimum order quantity: {{ $product->min_order_qty }}</div>
            @endif

            @if ($product->price > 0 && $product->in_stock > 0)
              <form method="POST" action="{{ route('cart.add') }}" class="js-cart-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="d-flex align-items-center gap-2 mb-3">
                  <span class="small">Quantity :</span>
                  <div class="pd-qty">
                    <button type="button" data-qty="-">−</button>
                    <input type="number" name="quantity" value="{{ max(1, $product->min_order_qty) }}" min="{{ max(1, $product->min_order_qty) }}"
                      max="{{ $product->in_stock }}" aria-label="Quantity">
                    <button type="button" data-qty="+">+</button>
                  </div>
                </div>
                <button type="submit" class="btn-store w-100 py-2 mb-2">
                  <i class="fa fa-shopping-cart"></i> Add to Cart
                </button>
                {{-- Buy Now: same form, alag URL pe (cart ko chhue bina seedha checkout) --}}
                <button type="submit" formaction="{{ route('cart.buynow') }}" class="btn-store-outline w-100 py-2 js-buy-now">
                  <i class="fa fa-bolt"></i> Buy Now
                </button>
              </form>
            @elseif ($product->price > 0)
              <button type="button" class="btn-store w-100 py-2" disabled>Out of Stock</button>
              <a href="{{ $enquiryUrl }}" class="btn-store-outline w-100 py-2 mt-2">Enquire for Availability</a>
            @else
              <a href="{{ $enquiryUrl }}" class="btn-store w-100 py-2">Get Best Price</a>
            @endif

            @php $inWishlist = isset(app('wishlist.ids')[$product->id]); @endphp
            <form method="POST" action="{{ route('wishlist.toggle') }}" class="js-wishlist-form mt-2">
              @csrf
              <input type="hidden" name="product_id" value="{{ $product->id }}">
              <button type="submit" class="btn btn-link p-0 small text-decoration-none pd-wl {{ $inWishlist ? 'is-active' : '' }}">
                <i class="fa {{ $inWishlist ? 'fa-heart' : 'fa-heart-o' }}"></i>
                <span>{{ $inWishlist ? 'In your Wishlist' : 'Add to Wishlist' }}</span>
              </button>
            </form>

            {{-- Pincode pe delivery check (Shiprocket) --}}
            <form class="pd-pincode mt-3 js-pincode-form" action="{{ route('pincode.check') }}" method="GET">
              <input type="hidden" name="product" value="{{ $product->id }}">
              <label class="small fw-semibold mb-1" for="pd-pincode">Check Delivery</label>
              <div class="d-flex">
                <input type="text" id="pd-pincode" name="pincode" maxlength="6" inputmode="numeric" placeholder="Enter pincode" class="form-control form-control-sm">
                <button type="submit" class="btn-store btn-sm-store">Check</button>
              </div>
              <div class="small mt-1 js-pincode-result"></div>
            </form>
          </div>
        </div>
      </div>

      {{-- ================= Protection + help ================= --}}
      <div class="pd-protect mb-3">
        <div class="pd-protect__head"><i class="fa fa-shield"></i> <strong>You're Protected With Every Order</strong></div>
        <div class="pd-protect__grid">
          <div><i class="fa fa-check-circle"></i><strong>100% Genuine Products</strong><span>Sourced from authorised channels</span></div>
          <div><i class="fa fa-certificate"></i><strong>Manufacturer Assured</strong><span>Warranty as per manufacturer terms</span></div>
          <div><i class="fa fa-file-text-o"></i><strong>GST Invoice</strong><span>With every order</span></div>
          <div><i class="fa fa-wrench"></i><strong>Technical Support</strong><span>Help to pick the right product</span></div>
          <div><i class="fa fa-briefcase"></i><strong>Business Features</strong><span>Bulk orders &amp; quotations</span></div>
          <div><i class="fa fa-refresh"></i><strong>Easy Replacement</strong><span>On eligible items</span></div>
        </div>
      </div>
      <div class="pd-help mb-5">
        <div>
          <strong>Need Help With This Product?</strong>
          <div class="small text-secondary">Product selection · Technical guidance · Bulk orders &amp; quotations · Order support</div>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ $site['phone_link'] ?? route('contact') }}" class="btn-store"><i class="fa fa-phone"></i> Call Now</a>
          @if ($site['whatsapp_link'])
            <a href="{{ $site['whatsapp_link'] }}?text={{ rawurlencode('Hi, I need help with: ' . $product->name . ($product->product_code ? ' (' . $product->product_code . ')' : '')) }}"
              target="_blank" rel="noopener" class="btn-store-outline"><i class="fa fa-whatsapp"></i> Chat Support</a>
          @else
            <a href="{{ $enquiryUrl }}" class="btn-store-outline"><i class="fa fa-envelope"></i> Send Enquiry</a>
          @endif
        </div>
      </div>

      {{-- ================= About this product ================= --}}
      <h4 class="fw-semibold mb-3">About this product</h4>
      <div class="accordion pd-accordion mb-5" id="about-product">
        @if (count($specs))
          <div class="accordion-item" id="more-info">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#acc-info">More Information</button>
            </h2>
            <div id="acc-info" class="accordion-collapse collapse show">
              <div class="accordion-body p-0">
                <table class="table spec-table mb-0">
                  <tbody>
                    @foreach ($specs as $item)
                      <tr>
                        @if ($item['label'])<th>{{ $item['label'] }}</th><td>{{ $item['value'] }}</td>
                        @else<td colspan="2">{{ $item['value'] }}</td>@endif
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        @endif

        @if ($product->description)
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#acc-desc">Description</button>
            </h2>
            <div id="acc-desc" class="accordion-collapse collapse show">
              <div class="accordion-body">{!! nl2br(e($product->description)) !!}</div>
            </div>
          </div>
        @endif

        @if ($product->pdf_datasheet_url)
          {{-- Datasheet default me khula: PDF page pe hi dikhta hai --}}
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#acc-pdf">Datasheet (PDF)</button>
            </h2>
            <div id="acc-pdf" class="accordion-collapse collapse show">
              <div class="accordion-body">
                <div class="d-flex gap-2 mb-3">
                  <a href="{{ route('product.datasheet', $product->slug) }}" target="_blank" rel="noopener" class="btn-store-outline py-1">
                    <i class="fa fa-external-link"></i> Open in new tab
                  </a>
                  <a href="{{ route('product.datasheet', $product->slug) }}" download class="btn-store-outline py-1">
                    <i class="fa fa-download"></i> Download
                  </a>
                </div>
                <iframe src="{{ route('product.datasheet', $product->slug) }}#view=FitH" class="pd-pdf" title="Datasheet" loading="lazy"></iframe>
                <div class="small text-secondary mt-2">PDF yahan na dikhe to "Open in new tab" dabao.</div>
              </div>
            </div>
          </div>
        @endif

        @if ($product->product_video)
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#acc-video">Product Video</button>
            </h2>
            <div id="acc-video" class="accordion-collapse collapse">
              <div class="accordion-body">
                <a href="{{ $product->product_video }}" target="_blank" rel="noopener">{{ $product->product_video }}</a>
              </div>
            </div>
          </div>
        @endif
      </div>

      {{-- ================= Related products ================= --}}
      @foreach ([['Similar Products', $related], ['More from ' . ($product->brand?->brandname ?? 'this brand'), $sameBrand]] as [$heading, $items])
        @if ($items->isNotEmpty())
          <section class="mb-5">
            <div class="store-section__head"><h2>{{ $heading }}</h2></div>
            <div class="swiper-container js-swiper-slider" data-settings='{{ $carousel }}'>
              <div class="swiper-wrapper">
                @foreach ($items as $item)
                  @include('frontend.partials.product-card', ['product' => $item, 'class' => 'swiper-slide h-auto'])
                @endforeach
              </div>
            </div>
          </section>
        @endif
      @endforeach

      {{-- ================= Why choose us ================= --}}
      <section class="pd-why mb-5">
        <h3 class="text-center fw-semibold mb-1">Why customers choose us</h3>
        <p class="text-center text-secondary mb-4">Built on trust, scale, and long-term support</p>
        <div class="pd-why__grid">
          <div><i class="fa fa-star"></i>Trusted Supplier</div>
          <div><i class="fa fa-truck"></i>Pan India Delivery</div>
          <div><i class="fa fa-check-circle"></i>Genuine Products</div>
          <div><i class="fa fa-headphones"></i>Dedicated Support</div>
          <div><i class="fa fa-briefcase"></i>Business Features</div>
          <div><i class="fa fa-file-text-o"></i>GST Invoice</div>
        </div>
      </section>
    </div>
  </main>
@endsection
