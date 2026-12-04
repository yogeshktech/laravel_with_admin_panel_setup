<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductsController;
use App\Http\Controllers\Admin\BrandsController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrdersController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\SettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


Route::get('admin/dashboard',[DashboardController::class, 'dashboard'])->name('admin.dashboard');
Route::get('admin/products',[ProductsController::class, 'AllProducts'])->name('admin.products');
Route::get('admin/Add-products',[ProductsController::class, 'create'])->name('admin.addproducts');

Route::get('admin/Brands',[BrandsController::class, 'AllBrands'])->name('admin.brands');
Route::get('admin/Add-brands',[BrandsController::class, 'BrandCreate'])->name('admin.addbrands');   

Route::get('admin/Category',[CategoryController::class, 'AllCategory'])->name('admin.category');
Route::get('admin/Add-Category',[CategoryController::class, 'CategoryCreate'])->name('admin.addcategory');  

Route::get('admin/orders',[OrdersController::class, 'AllOrders'])->name('admin.orders');
Route::get('admin/orders/details',[OrdersController::class, 'OrdersDetails'])->name('admin.orders.details');

Route::get('admin/slider',[SliderController::class, 'AllSlide'])->name('admin.slider');
Route::get('admin/add/slider',[SliderController::class, 'AddSlide'])->name('admin.add.slide');

Route::get('admin/coupons',[CouponController::class, 'AllCoupons'])->name('admin.coupons');
Route::get('admin/add/coupon',[CouponController::class, 'AddCoupon'])->name('admin.add.coupon');


Route::get('admin/users',[ProfileController::class, 'AllUsers'])->name('admin.users');

Route::get('admin/settings',[SettingController::class, 'Settings'])->name('admin.settings');
