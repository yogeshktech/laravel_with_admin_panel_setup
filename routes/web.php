<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductsController;
use App\Http\Controllers\Admin\BrandsController;
use App\Http\Controllers\Admin\ColorController;
use App\Http\Controllers\Admin\SizeController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrdersController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Frontend\IndexController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\Frontend\AccountController;
use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\PaymentController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\Admin\PagesController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\SiteSettingController;


// Public Admin Login Routes
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AdminController::class, 'AdminLogin'])->name('login');
    Route::post('/login', [AdminController::class, 'AdminLoggedin'])->name('login.submit');

    // Protected Admin Routes
    Route::middleware(['admin'])->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

        // Logout
        Route::post('/logout', [AdminController::class, 'AdminLogout'])->name('logout');
            

        // Products
        Route::get('/products', [ProductsController::class, 'AllProducts'])->name('products');
        Route::get('/Add-products', [ProductsController::class, 'create'])->name('addproducts');
        Route::post('/products/store', [ProductsController::class, 'ProductStore'])->name('products.store');
        Route::get('/products/export', [ProductsController::class, 'ProductExport'])->name('products.export');
        Route::get('/products/import-sample', [ProductsController::class, 'ProductSample'])->name('products.sample');
        Route::post('/products/import', [ProductsController::class, 'ProductImport'])->name('products.import');
        Route::get('/products/import/{id}/status', [ProductsController::class, 'ProductImportStatus'])->name('products.import.status');
        Route::delete('/products/bulk-delete', [ProductsController::class, 'ProductBulkDelete'])->name('products.bulkdelete');
        Route::get('/product/edit/{slug}', [ProductsController::class, 'ProductEdit'])->name('product.edit');
        Route::put('/product/update/{slug}', [ProductsController::class, 'ProductUpdate'])->name('product.update');
        Route::delete('/product/delete/{slug}', [ProductsController::class, 'ProductDelete'])->name('product.delete');
            

        // Brands
        Route::get('/Brands', [BrandsController::class, 'AllBrands'])->name('brands');
        Route::get('/Add-brands', [BrandsController::class, 'BrandCreate'])->name('addbrands');
        Route::post('/brands/store', [BrandsController::class, 'BrandStore'])->name('brands.store');
        Route::get('/brand/edit/{slug}', [BrandsController::class, 'BrandEdit'])->name('brand.edit');
        Route::put('/brand/update/{slug}', [BrandsController::class, 'BrandUpdate'])->name('brand.update');
        Route::delete('/brand/delete/{slug}', [BrandsController::class, 'BrandDelete'])->name('brand.delete');

        // Colors
        Route::get('/Colors', [ColorController::class, 'AllColors'])->name('colors');
        Route::get('/Add-colors', [ColorController::class, 'ColorCreate'])->name('addcolors');
        Route::post('/colors/store', [ColorController::class, 'ColorStore'])->name('colors.store');
        Route::get('/color/edit/{slug}', [ColorController::class, 'ColorEdit'])->name('color.edit');
        Route::put('/color/update/{slug}', [ColorController::class, 'ColorUpdate'])->name('color.update');
        Route::delete('/color/delete/{slug}', [ColorController::class, 'ColorDelete'])->name('color.delete');
            
        // Sizes
        Route::get('/Sizes', [SizeController::class, 'AllSizes'])->name('sizes');
        Route::get('/Add-sizes', [SizeController::class, 'SizeCreate'])->name('addsizes');
        Route::post('/sizes/store', [SizeController::class, 'SizeStore'])->name('sizes.store');
        Route::get('/size/edit/{slug}', [SizeController::class, 'SizeEdit'])->name('sizes.edit');
        Route::put('/size/update/{slug}', [SizeController::class, 'SizeUpdate'])->name('size.update');
        Route::delete('/size/delete/{slug}', [SizeController::class, 'SizeDelete'])->name('size.delete');


        // Category
        Route::get('/Category', [CategoryController::class, 'AllCategory'])->name('category');
        Route::get('/Add-Category', [CategoryController::class, 'CategoryCreate'])->name('addcategory');
        Route::post('/category/store', [CategoryController::class, 'CategoryStore'])->name('category.store');
        Route::get('/category/edit/{slug}', [CategoryController::class, 'CategoryEdit'])->name('category.edit');
        Route::put('/category/update/{slug}', [CategoryController::class, 'CategoryUpdate'])->name('category.update');
        Route::delete('/category/delete/{slug}', [CategoryController::class, 'CategoryDelete'])->name('category.delete');
            

        // Orders
        Route::get('/orders', [OrdersController::class, 'AllOrders'])->name('orders');
        Route::get('/orders/{id}', [OrdersController::class, 'OrdersDetails'])->whereNumber('id')->name('orders.details');
        Route::put('/orders/{id}/status', [OrdersController::class, 'OrderStatus'])->name('orders.status');
        Route::post('/orders/{id}/shiprocket', [OrdersController::class, 'OrderShiprocket'])->name('orders.shiprocket');
        Route::post('/orders/{id}/track', [OrdersController::class, 'OrderTrack'])->name('orders.track');
            

        // Sliders
        Route::get('/slider', [SliderController::class, 'AllSlide'])->name('slider');
        Route::get('/add/slider', [SliderController::class, 'AddSlide'])->name('add.slide');
        Route::post('/add/slider/store',[SliderController::class, 'SliderStore'])->name('slider.store');
        Route::get('/slider/edit/{slug}',[SliderController::class, 'EditSlide'])->name('slider.edit');
        Route::put('/slider/update/{slug}', [SliderController::class, 'SlideUpdate'])->name('slider.update');
        Route::delete('/slider/delete/{slug}',[SliderController::class, 'SliderDelete'])->name('slide.delete');
            

        // Coupons
        Route::get('/coupons', [CouponController::class, 'AllCoupons'])->name('coupons');
        Route::get('/add/coupon', [CouponController::class, 'AddCoupon'])->name('add.coupon');
        Route::post('/coupon/store', [CouponController::class, 'CouponStore'])->name('coupon.store');
        Route::get('/coupon/edit/{id}', [CouponController::class, 'CouponEdit'])->name('coupon.edit');
        Route::put('/coupon/update/{id}', [CouponController::class, 'CouponUpdate'])->name('coupon.update');
        Route::delete('/coupon/delete/{id}', [CouponController::class, 'CouponDelete'])->name('coupon.delete');
            

        // Users
        Route::get('/users', [ProfileController::class, 'AllUsers'])->name('users');
            

        // Site settings (logo, contact, social...), Pages, Enquiries
        Route::get('/site-settings', [SiteSettingController::class, 'edit'])->name('site.settings');
        Route::put('/site-settings', [SiteSettingController::class, 'update'])->name('site.settings.update');
        Route::get('/pages', [PagesController::class, 'index'])->name('pages');
        Route::get('/pages/create', [PagesController::class, 'create'])->name('pages.create');
        Route::post('/pages', [PagesController::class, 'store'])->name('pages.store');
        Route::get('/pages/{id}/edit', [PagesController::class, 'edit'])->name('pages.edit');
        Route::put('/pages/{id}', [PagesController::class, 'update'])->name('pages.update');
        Route::delete('/pages/{id}', [PagesController::class, 'destroy'])->name('pages.delete');
        Route::get('/enquiries', [EnquiryController::class, 'index'])->name('enquiries');
        Route::get('/enquiries/{id}', [EnquiryController::class, 'show'])->name('enquiries.show');
        Route::delete('/enquiries/{id}', [EnquiryController::class, 'destroy'])->name('enquiries.delete');

        // Settings
        Route::get('/settings', [SettingController::class, 'Settings'])->name('settings');
        Route::put('/settings/profile', [SettingController::class, 'ProfileUpdate'])->name('settings.profile');
        Route::put('/settings/password', [SettingController::class, 'PasswordUpdate'])->name('settings.password');
    });

});


// Frontend Route
Route::get('/',[IndexController::class, 'index'])->name('index');
Route::get('/about-us',[IndexController::class, 'Aboutus'])->name('about');
Route::get('/contact-us',[IndexController::class, 'Contactus'])->name('contact');
Route::post('/contact-us',[IndexController::class, 'ContactSubmit'])->middleware('throttle:5,1')->name('contact.submit');
Route::get('/page/{slug}',[IndexController::class, 'showPage'])->name('page.show');
Route::get('/cart',[CartController::class, 'allCart'])->name('cart');
Route::get('/shop',[ShopController::class, 'allShop'])->name('shop');
Route::get('/category/{slug}',[ShopController::class, 'allShop'])->name('shop.category');
Route::get('/brand/{slug}',[ShopController::class, 'allShop'])->name('shop.brand');
Route::get('/product/{slug}',[ShopController::class, 'productDetails'])->name('product.details');
Route::get('/product/{slug}/datasheet',[ShopController::class, 'datasheet'])->name('product.datasheet');
Route::get('/product-details',[ShopController::class, 'oldDetails'])->name('details'); // purane links ke liye

Route::get('/privacy-policy',[IndexController::class, 'PrivacyPolicy'])->name('privacy.policy');
Route::get('/terms-conditions',[IndexController::class, 'TermsConditions'])->name('terms.conditions');

// Cart (login ke bina bhi chalta hai)
Route::post('/cart/add',[CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update',[CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}',[CartController::class, 'remove'])->name('cart.remove');
Route::post('/buy-now',[CartController::class, 'buyNow'])->name('cart.buynow');
Route::get('/check-pincode',[CartController::class, 'checkPincode'])->middleware('throttle:30,1')->name('pincode.check');
Route::post('/wishlist/toggle',[WishlistController::class, 'toggle'])->name('wishlist.toggle');

// Razorpay webhook (Razorpay ka server bhejta hai: CSRF bootstrap/app.php me band kiya hai)
Route::post('/razorpay/webhook',[PaymentController::class, 'webhook'])->name('razorpay.webhook');

// User Auth
Route::middleware('guest')->group(function () {
    Route::get('/login',[AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',[AuthController::class, 'login'])->middleware('throttle:20,1')->name('login.submit');
    Route::get('/register',[AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

    // Checkout + Payment
    Route::get('/checkout',[CartController::class, 'checkout'])->name('checkout');
    Route::post('/checkout',[CartController::class, 'placeOrder'])->name('checkout.place');
    Route::get('/payment/{number}',[PaymentController::class, 'show'])->name('payment.show');
    Route::post('/payment/{number}/verify',[PaymentController::class, 'verify'])->name('payment.verify');
    Route::post('/payment/{number}/failed',[PaymentController::class, 'failed'])->name('payment.failed');
    Route::get('/order-confirmation/{number}',[CartController::class, 'orderConfirmation'])->name('order.confirmation');

    // User Account
    Route::get('/my-account',[AccountController::class, 'myAccount'])->name('my.account');
    Route::get('/account-address',[AccountController::class, 'accountAddress'])->name('account.address');
    Route::post('/account-address',[AccountController::class, 'addressStore'])->name('account.address.store');
    Route::post('/account-address/{id}/default',[AccountController::class, 'addressDefault'])->name('account.address.default');
    Route::delete('/account-address/{id}',[AccountController::class, 'addressDelete'])->name('account.address.delete');
    Route::get('/account-details',[AccountController::class, 'accountDetails'])->name('account.details');
    Route::put('/account-details',[AccountController::class, 'updateDetails'])->name('account.details.update');
    Route::put('/account-password',[AccountController::class, 'updatePassword'])->name('account.password.update');
    Route::get('/account-orders',[AccountController::class, 'accountOrders'])->name('account.orders');
    Route::get('/account-orders/{number}',[AccountController::class, 'accountOrderDetails'])->name('account.orders.details');
    Route::post('/account-orders/{number}/track',[AccountController::class, 'trackOrder'])->name('account.orders.track');
    Route::get('/wishlist',[WishlistController::class, 'index'])->name('wishlist');
    Route::get('/account-wishlist',[WishlistController::class, 'account'])->name('account.wishlist');
});
