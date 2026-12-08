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
        Route::get('/orders/details', [OrdersController::class, 'OrdersDetails'])->name('orders.details');
            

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
            

        // Settings
        Route::get('/settings', [SettingController::class, 'Settings'])->name('settings');
        Route::put('/settings/profile', [SettingController::class, 'ProfileUpdate'])->name('settings.profile');
        Route::put('/settings/password', [SettingController::class, 'PasswordUpdate'])->name('settings.password');
    });

});