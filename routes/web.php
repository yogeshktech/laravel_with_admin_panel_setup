<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductsController;
use App\Http\Controllers\Admin\BrandsController;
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
        // Route::put('/brand/edit/{slug}', [BrandsController::class, 'BrandEdit'])->name('admin.brand.edit');
        // Edit page open
        Route::get('/brand/edit/{slug}', [BrandsController::class, 'BrandEdit'])
            ->name('brand.edit');

        // Update brand
        Route::put('/brand/update/{slug}', [BrandsController::class, 'BrandUpdate'])
            ->name('brand.update');

        // Delete brand
        Route::delete('/brand/delete/{slug}', [BrandsController::class, 'BrandDelete'])
            ->name('brand.delete');
    
            

        // Category
        Route::get('/Category', [CategoryController::class, 'AllCategory'])->name('category');
        Route::get('/Add-Category', [CategoryController::class, 'CategoryCreate'])->name('addcategory');
            

        // Orders
        Route::get('/orders', [OrdersController::class, 'AllOrders'])->name('orders');
        Route::get('/orders/details', [OrdersController::class, 'OrdersDetails'])->name('orders.details');
            

        // Slider
        Route::get('/slider', [SliderController::class, 'AllSlide'])->name('slider');
        Route::get('/add/slider', [SliderController::class, 'AddSlide'])->name('add.slide');
            

        // Coupons
        Route::get('/coupons', [CouponController::class, 'AllCoupons'])->name('coupons');
        Route::get('/add/coupon', [CouponController::class, 'AddCoupon'])->name('add.coupon');
            

        // Users
        Route::get('/users', [ProfileController::class, 'AllUsers'])->name('users');
            

        // Settings
        Route::get('/settings', [SettingController::class, 'Settings'])->name('settings');
    });

});