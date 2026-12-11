<div class="section-menu-left">
    <div class="box-logo">
        <a href="{{route('admin.dashboard')}}" id="site-logo-inner">
            <img class="" id="logo_header" alt="" src="{{ $site['logo_url'] }}" data-light="{{ $site['logo_url'] }}"
                data-dark="{{ $site['logo_url'] }}">
        </a>
        <div class="button-show-hide">
            <i class="icon-menu-left"></i>
        </div>
    </div>
    <div class="center">
        <div class="center-item">
            <div class="center-heading">Main Home</div>
            <ul class="menu-list">
                <li class="menu-item">
                    <a href="{{route('admin.dashboard')}}" class="">
                        <div class="icon"><i class="icon-grid"></i></div>
                        <div class="text">Dashboard</div>
                    </a>
                </li>
            </ul>
        </div>
        <div class="center-item">
            <ul class="menu-list">
                <li class="menu-item has-children">
                    <a href="javascript:void(0);" class="menu-item-button">
                        <div class="icon"><i class="icon-shopping-cart"></i></div>
                        <div class="text">Products</div>
                    </a>
                    <ul class="sub-menu">
                        <li class="sub-menu-item">
                            <a href="{{ route('admin.addproducts') }}" class="">
                                <div class="text">Add Product</div>
                            </a>
                        </li>
                        <li class="sub-menu-item">
                            <a href="{{route('admin.products')}}" class="">
                                <div class="text">All Products</div>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="menu-item has-children">
                    <a href="javascript:void(0);" class="menu-item-button">
                        <div class="icon"><i class="icon-layers"></i></div>
                        <div class="text">Brand</div>
                    </a>
                    <ul class="sub-menu">
                        <!-- <li class="sub-menu-item">
                            <a href="{{ route('admin.addbrands') }}" class="">
                                <div class="text">New Brand</div>
                            </a>
                        </li> -->
                        <li class="sub-menu-item">
                            <a href="{{route('admin.brands')}}" class="">
                                <div class="text">All Brands</div>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="menu-item has-children">
                    <a href="javascript:void(0);" class="menu-item-button">
                        <div class="icon"><i class="icon-layers"></i></div>
                        <div class="text">Colors</div>
                    </a>
                    <ul class="sub-menu">
                        <li class="sub-menu-item">
                            <a href="{{route('admin.colors')}}" class="">
                                <div class="text">All Colors</div>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="menu-item has-children">
                    <a href="javascript:void(0);" class="menu-item-button">
                        <div class="icon"><i class="icon-layers"></i></div>
                        <div class="text">Sizes</div>
                    </a>
                    <ul class="sub-menu">
                        <li class="sub-menu-item">
                            <a href="{{route('admin.sizes')}}" class="">
                                <div class="text">All Sizes</div>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="menu-item has-children">
                    <a href="javascript:void(0);" class="menu-item-button">
                        <div class="icon"><i class="icon-layers"></i></div>
                        <div class="text">Category</div>
                    </a>
                    <ul class="sub-menu">
                        <!-- <li class="sub-menu-item">
                            <a href="{{ route('admin.addcategory') }}" class="">
                                <div class="text">New Category</div>
                            </a>
                        </li> -->
                        <li class="sub-menu-item">
                            <a href="{{route('admin.category')}}" class="">
                                <div class="text">Categories</div>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="menu-item has-children">
                    <a href="javascript:void(0);" class="menu-item-button">
                        <div class="icon"><i class="icon-file-plus"></i></div>
                        <div class="text">Order</div>
                    </a>
                    <ul class="sub-menu">
                        <li class="sub-menu-item">
                            <a href="{{route('admin.orders')}}" class="">
                                <div class="text">All Orders</div>
                            </a>
                        </li>
                        <!-- <li class="sub-menu-item">
                            <a href="order-tracking.html" class="">
                                <div class="text">Order tracking</div>
                            </a>
                        </li> -->
                    </ul>
                </li>
                <li class="menu-item">
                    <a href="{{route('admin.slider')}}" class="">
                        <div class="icon"><i class="icon-image"></i></div>
                        <div class="text">All Slider</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{route('admin.coupons')}}" class="">
                        <div class="icon"><i class="icon-grid"></i></div>
                        <div class="text">Coupons</div>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="{{route('admin.users')}}" class="">
                        <div class="icon"><i class="icon-user"></i></div>
                        <div class="text">Users</div>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="{{route('admin.enquiries')}}" class="">
                        <div class="icon"><i class="icon-mail"></i></div>
                        <div class="text">Enquiries
                            @php $newEnquiries = \App\Models\ContactMessage::where('is_read', false)->count(); @endphp
                            @if ($newEnquiries)<span class="badge bg-danger ms-1">{{ $newEnquiries }}</span>@endif
                        </div>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="{{route('admin.pages')}}" class="">
                        <div class="icon"><i class="icon-file-text"></i></div>
                        <div class="text">Pages</div>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="{{route('admin.site.settings')}}" class="">
                        <div class="icon"><i class="icon-globe"></i></div>
                        <div class="text">Site Settings</div>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="{{route('admin.settings')}}" class="">
                        <div class="icon"><i class="icon-settings"></i></div>
                        <div class="text">My Profile</div>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>