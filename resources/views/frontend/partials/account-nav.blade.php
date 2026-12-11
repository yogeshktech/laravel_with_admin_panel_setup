          <ul class="account-nav">
            <li><a href="{{ route('my.account') }}" class="menu-link menu-link_us-s {{ request()->routeIs('my.account') ? 'menu-link_active' : '' }}">Dashboard</a></li>
            <li><a href="{{ route('account.orders') }}" class="menu-link menu-link_us-s {{ request()->routeIs('account.orders', 'account.orders.details') ? 'menu-link_active' : '' }}">Orders</a></li>
            <li><a href="{{ route('account.address') }}" class="menu-link menu-link_us-s {{ request()->routeIs('account.address') ? 'menu-link_active' : '' }}">Addresses</a></li>
            <li><a href="{{ route('account.details') }}" class="menu-link menu-link_us-s {{ request()->routeIs('account.details') ? 'menu-link_active' : '' }}">Account Details</a></li>
            <li><a href="{{ route('account.wishlist') }}" class="menu-link menu-link_us-s {{ request()->routeIs('account.wishlist') ? 'menu-link_active' : '' }}">Wishlist</a></li>
            <li>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="menu-link menu-link_us-s btn btn-link p-0 text-decoration-none">Logout</button>
              </form>
            </li>
          </ul>
