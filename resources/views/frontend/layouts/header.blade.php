<div class="header-mobile header_sticky">
    <div class="container d-flex align-items-center h-100">
      <a class="mobile-nav-activator d-block position-relative" href="#">
        <svg class="nav-icon" width="25" height="18" viewBox="0 0 25 18" xmlns="http://www.w3.org/2000/svg">
          <use href="#icon_nav" />
        </svg>
        <button class="btn-close-lg position-absolute top-0 start-0 w-100"></button>
      </a>

      <div class="logo">
        <a href="{{ route('index') }}">
          <img src="{{ $site['logo_url'] }}" alt="{{ $site['site_name'] }}" class="logo__image d-block" />
        </a>
      </div>

      <a href="{{ route('cart') }}" class="header-tools__item header-tools__cart position-relative">
        <svg class="d-block" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <use href="#icon_cart" />
        </svg>
        <span class="store-cart-count js-cart-count {{ $cartCount ? '' : 'd-none' }}">{{ $cartCount }}</span>
      </a>
    </div>

    <nav
      class="header-mobile__navigation navigation d-flex flex-column w-100 position-absolute top-100 bg-body overflow-auto">
      <div class="container">
        <form action="{{ route('shop') }}" method="GET" class="search-field position-relative mt-4 mb-3">
          <div class="position-relative">
            <input class="search-field__input w-100 border rounded-1" type="text" name="q" value="{{ request('q') }}"
              placeholder="Search products" />
            <button class="btn-icon search-popup__submit pb-0 me-2" type="submit">
              <svg class="d-block" width="20" height="20" viewBox="0 0 20 20" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <use href="#icon_search" />
              </svg>
            </button>
            <button class="btn-icon btn-close-lg search-popup__reset pb-0 me-2" type="reset"></button>
          </div>

          <div class="position-absolute start-0 top-100 m-0 w-100">
            <div class="search-result"></div>
          </div>
        </form>
      </div>

      <div class="container">
        <div class="overflow-hidden">
          <ul class="navigation__list list-unstyled position-relative">
            <li class="navigation__item">
              <a href="{{ route('index') }}" class="navigation__link">Home</a>
            </li>
            <li class="navigation__item">
              <a href="{{ route('shop') }}" class="navigation__link">Shop</a>
            </li>
            @foreach ($menuCategories as $category)
              <li class="navigation__item">
                <a href="{{ route('shop.category', $category->categoryslug) }}" class="navigation__link">{{ $category->categoryname }}</a>
              </li>
            @endforeach
            <li class="navigation__item">
              <a href="{{ route('cart') }}" class="navigation__link">Cart</a>
            </li>
            <li class="navigation__item">
              <a href="{{ route('about') }}" class="navigation__link">About</a>
            </li>
            <li class="navigation__item">
              <a href="{{ route('contact') }}" class="navigation__link">Contact</a>
            </li>
          </ul>
        </div>
      </div>

      <div class="border-top mt-auto pb-2">
        <a href="{{ auth()->check() ? route('my.account') : route('login') }}" class="customer-links container mt-4 mb-2 pb-1 d-block text-decoration-none text-dark">
          <svg class="d-inline-block align-middle" width="20" height="20" viewBox="0 0 20 20" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <use href="#icon_user" />
          </svg>
          <span class="d-inline-block ms-2 text-uppercase align-middle fw-medium">{{ auth()->check() ? 'My Account' : 'Login / Register' }}</span>
        </a>

        @if ($site['socials'])
          <ul class="container social-links list-unstyled d-flex flex-wrap gap-2 mb-0">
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
    </nav>
  </div>


  <header id="header" class="header header-store sticky_disabled">
    {{-- ===== Top bar ===== --}}
    <div class="store-topbar">
      <div class="container d-flex justify-content-between align-items-center">
        <div class="d-flex gap-4">
          @foreach (['fa-check-circle' => 'topbar_text_1', 'fa-file-text-o' => 'topbar_text_2', 'fa-truck' => 'topbar_text_3'] as $icon => $key)
            @if ($site[$key])<span><i class="fa {{ $icon }}"></i> {{ $site[$key] }}</span>@endif
          @endforeach
        </div>
        <div class="d-flex gap-4">
          @if ($site['phone'])<a href="{{ $site['phone_link'] }}"><i class="fa fa-phone"></i> {{ $site['phone'] }}</a>@endif
          <a href="{{ route('contact') }}"><i class="fa fa-cubes"></i> Bulk Enquiry</a>
          <a href="{{ route('account.orders') }}">Track Order</a>
          <a href="{{ route('contact') }}">Help</a>
        </div>
      </div>
    </div>

    {{-- ===== Logo + search + icons ===== --}}
    <div class="store-mainbar">
      <div class="container d-flex align-items-center gap-4">
        <div class="logo flex-shrink-0">
          <a href="{{ route('index') }}">
            <img src="{{ $site['logo_url'] }}" alt="{{ $site['site_name'] }}" class="logo__image d-block" />
          </a>
        </div>

        <form action="{{ route('shop') }}" method="GET" class="store-search flex-grow-1 d-flex">
          <select name="category" class="store-search__cat" aria-label="Category">
            <option value="">All Categories</option>
            @foreach ($menuCategories as $category)
              <option value="{{ $category->categoryslug }}" {{ request('category') === $category->categoryslug ? 'selected' : '' }}>
                {{ $category->categoryname }}
              </option>
            @endforeach
          </select>
          <input type="text" name="q" value="{{ request('q') }}" class="store-search__input"
            placeholder="Search by product name, brand or product code..." />
          <button type="submit" class="store-search__btn" aria-label="Search">
            <svg width="18" height="18" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <use href="#icon_search" />
            </svg>
          </button>
        </form>

        <div class="store-tools d-flex align-items-center gap-4 flex-shrink-0">
          @auth
            <div class="store-account">
              <a href="{{ route('my.account') }}" class="store-tools__item">
                <svg width="22" height="22" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><use href="#icon_user" /></svg>
                <span>{{ \Illuminate\Support\Str::limit(strtok(auth()->user()->name, ' '), 10) }}</span>
              </a>
              <div class="store-account__menu">
                <a href="{{ route('my.account') }}">My Account</a>
                <a href="{{ route('account.orders') }}">My Orders</a>
                <a href="{{ route('account.address') }}">Addresses</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Logout</button></form>
              </div>
            </div>
          @else
            <a href="{{ route('login') }}" class="store-tools__item">
              <svg width="22" height="22" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><use href="#icon_user" /></svg>
              <span>Login</span>
            </a>
          @endauth
          <a href="{{ route('wishlist') }}" class="store-tools__item position-relative">
            <svg width="22" height="22" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><use href="#icon_heart" /></svg>
            <span>Wishlist</span>
            <span class="store-cart-count js-wishlist-count {{ $wishlistCount ? '' : 'd-none' }}">{{ $wishlistCount }}</span>
          </a>
          <a href="{{ route('cart') }}" class="store-tools__item position-relative">
            <svg width="22" height="22" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><use href="#icon_cart" /></svg>
            <span>Cart</span>
            <span class="store-cart-count js-cart-count {{ $cartCount ? '' : 'd-none' }}">{{ $cartCount }}</span>
          </a>
        </div>
      </div>
    </div>

    {{-- ===== Navigation + mega menu ===== --}}
    <nav class="store-nav">
      <div class="container d-flex align-items-center">
        <div class="store-mega">
          <button type="button" class="store-mega__toggle">
            <i class="fa fa-bars"></i> All Categories <i class="fa fa-angle-down"></i>
          </button>
          <div class="store-mega__panel">
            <ul class="store-mega__mains list-unstyled mb-0">
              @foreach ($menuCategories as $category)
                <li class="store-mega__main {{ $loop->first ? 'is-active' : '' }}">
                  <a href="{{ route('shop.category', $category->categoryslug) }}">
                    {{ $category->categoryname }} <i class="fa fa-angle-right"></i>
                  </a>
                  <div class="store-mega__subs">
                    <h6 class="mb-3">
                      <a href="{{ route('shop.category', $category->categoryslug) }}">{{ $category->categoryname }}</a>
                      <small class="text-secondary">({{ number_format($category->products_total) }} products)</small>
                    </h6>
                    @if ($category->menu_children->isNotEmpty())
                      <ul class="list-unstyled store-mega__sublist">
                        @foreach ($category->menu_children as $child)
                          <li>
                            <a href="{{ route('shop.category', $child->categoryslug) }}">{{ $child->categoryname }}</a>
                            <span class="text-secondary">{{ $child->products_total }}</span>
                          </li>
                        @endforeach
                      </ul>
                    @endif
                    <a href="{{ route('shop.category', $category->categoryslug) }}" class="store-mega__all">
                      View all {{ $category->categoryname }} &rarr;
                    </a>
                  </div>
                </li>
              @endforeach
              <li class="store-mega__main">
                <a href="{{ route('shop') }}"><strong>Browse all products</strong></a>
              </li>
            </ul>
          </div>
        </div>

        <ul class="store-nav__links list-unstyled d-flex mb-0">
          <li><a href="{{ route('index') }}">Home</a></li>
          @foreach ($menuCategories->take(4) as $category)
            <li><a href="{{ route('shop.category', $category->categoryslug) }}">{{ $category->categoryname }}</a></li>
          @endforeach
          <li><a href="{{ route('shop') }}">All Products</a></li>
          <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
      </div>
    </nav>
  </header>