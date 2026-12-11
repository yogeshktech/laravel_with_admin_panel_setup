<footer class="footer footer_type_2">
    <div class="footer-middle container">
      <div class="row row-cols-lg-5 row-cols-2">
        <div class="footer-column footer-store-info col-12 mb-4 mb-lg-0">
          <div class="logo">
            <a href="{{ route('index') }}">
              <img src="{{ $site['footer_logo_url'] }}" alt="{{ $site['site_name'] }}" class="logo__image d-block" />
            </a>
          </div>
          @if ($site['footer_about'])<p class="small text-secondary">{{ $site['footer_about'] }}</p>@endif
          @if ($site['address'])<p class="footer-address"><i class="fa fa-map-marker me-1"></i> {!! nl2br(e($site['address'])) !!}</p>@endif
          @if ($site['email'])<p class="m-0"><a href="mailto:{{ $site['email'] }}"><strong class="fw-medium">{{ $site['email'] }}</strong></a></p>@endif
          @if ($site['phone'])<p><a href="{{ $site['phone_link'] }}"><strong class="fw-medium">{{ $site['phone'] }}</strong></a></p>@endif

          @if ($site['socials'])
            <ul class="social-links list-unstyled d-flex flex-wrap mb-0 gap-2">
              @foreach ($site['socials'] as $network => $link)
                <li>
                  <a href="{{ $link }}" target="_blank" rel="noopener" class="footer__social-link d-block" aria-label="{{ ucfirst($network) }}">
                    <i class="fa fa-{{ $network === 'youtube' ? 'youtube-play' : $network }}"></i>
                  </a>
                </li>
              @endforeach
            </ul>
          @endif
        </div>

        <div class="footer-column footer-menu mb-4 mb-lg-0">
          <h6 class="sub-menu__title text-uppercase">Company</h6>
          <ul class="sub-menu__list list-unstyled">
            @foreach ($footerPages as $page)
              <li class="sub-menu__item"><a href="{{ $page->url }}" class="menu-link menu-link_us-s">{{ $page->title }}</a></li>
            @endforeach
            <li class="sub-menu__item"><a href="{{ route('contact') }}" class="menu-link menu-link_us-s">Contact Us</a></li>
          </ul>
        </div>

        <div class="footer-column footer-menu mb-4 mb-lg-0">
          <h6 class="sub-menu__title text-uppercase">Top Brands</h6>
          <ul class="sub-menu__list list-unstyled">
            @foreach ($footerBrands as $brand)
              <li class="sub-menu__item"><a href="{{ route('shop.brand', $brand->brandslug) }}" class="menu-link menu-link_us-s">{{ $brand->brandname }}</a></li>
            @endforeach
            <li class="sub-menu__item"><a href="{{ route('shop') }}" class="menu-link menu-link_us-s">All Products</a></li>
          </ul>
        </div>

        <div class="footer-column footer-menu mb-4 mb-lg-0">
          <h6 class="sub-menu__title text-uppercase">Help</h6>
          <ul class="sub-menu__list list-unstyled">
            <li class="sub-menu__item"><a href="{{ route('contact') }}" class="menu-link menu-link_us-s">Customer Support</a></li>
            <li class="sub-menu__item"><a href="{{ route('contact') }}" class="menu-link menu-link_us-s">Bulk Enquiry</a></li>
            <li class="sub-menu__item"><a href="{{ route('my.account') }}" class="menu-link menu-link_us-s">My Account</a></li>
            <li class="sub-menu__item"><a href="{{ route('account.orders') }}" class="menu-link menu-link_us-s">Track Order</a></li>
            <li class="sub-menu__item"><a href="{{ route('wishlist') }}" class="menu-link menu-link_us-s">Wishlist</a></li>
          </ul>
        </div>

        <div class="footer-column footer-menu mb-4 mb-lg-0">
          <h6 class="sub-menu__title text-uppercase">Categories</h6>
          <ul class="sub-menu__list list-unstyled">
            @foreach ($footerCategories as $category)
              <li class="sub-menu__item"><a href="{{ route('shop.category', $category->categoryslug) }}" class="menu-link menu-link_us-s">{{ $category->categoryname }}</a></li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="container d-md-flex align-items-center">
        <span class="footer-copyright me-auto">{{ $site['copyright'] }}</span>
        <div class="footer-settings d-md-flex align-items-center">
          <a href="{{ route('privacy.policy') }}">Privacy Policy</a> &nbsp;|&nbsp; <a href="{{ route('terms.conditions') }}">Terms &amp;
            Conditions</a>
        </div>
      </div>
    </div>
  </footer>


  <footer class="footer-mobile container w-100 px-5 d-md-none bg-body">
    <div class="row text-center">
      <div class="col-4">
        <a href="{{ route('index') }}" class="footer-mobile__link d-flex flex-column align-items-center">
          <svg class="d-block" width="18" height="18" viewBox="0 0 18 18" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <use href="#icon_home" />
          </svg>
          <span>Home</span>
        </a>
      </div>

      <div class="col-4">
        <a href="{{ route('shop') }}" class="footer-mobile__link d-flex flex-column align-items-center">
          <svg class="d-block" width="18" height="18" viewBox="0 0 18 18" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <use href="#icon_hanger" />
          </svg>
          <span>Shop</span>
        </a>
      </div>

      <div class="col-4">
        <a href="{{ route('wishlist') }}" class="footer-mobile__link d-flex flex-column align-items-center">
          <div class="position-relative">
            <svg class="d-block" width="18" height="18" viewBox="0 0 20 20" fill="none"
              xmlns="http://www.w3.org/2000/svg">
              <use href="#icon_heart" />
            </svg>
            <span class="wishlist-amount d-block position-absolute js-wishlist-count {{ $wishlistCount ? '' : 'd-none' }}">{{ $wishlistCount }}</span>
          </div>
          <span>Wishlist</span>
        </a>
      </div>
    </div>
  </footer>