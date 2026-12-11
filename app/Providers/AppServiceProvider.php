<?php

namespace App\Providers;

use App\Support\Catalog;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Website settings (logo, phone, address...) har view me $site naam se.
        // Ek request me sirf ek baar banti hain (singleton), fir har view ko wahi milti hain.
        $this->app->scoped('site.settings', fn () => \App\Models\Setting::forViews());
        // Login user ki wishlist ke product ids (heart icon bhara dikhane ke liye)
        $this->app->scoped('wishlist.ids', fn () => auth()->check()
            ? auth()->user()->wishlist()->pluck('product_id')->flip()->all()
            : []);
        View::composer('*', function ($view) {
            $view->with('site', app('site.settings'));
        });

        // Frontend header (mega menu) aur footer ko har page pe categories/brands chahiye
        View::composer('frontend.layouts.header', function ($view) {
            $view->with('menuCategories', Catalog::menuCategories(12));
            $view->with('cartCount', \App\Support\Cart::count());
            $view->with('wishlistCount', count(app('wishlist.ids')));
        });

        View::composer('frontend.layouts.footer', function ($view) {
            $view->with([
                'footerCategories' => Catalog::menuCategories(6),
                'footerBrands' => Catalog::topBrands(6),
                'footerPages' => \App\Models\Page::footerLinks(),
                'wishlistCount' => count(app('wishlist.ids')),
            ]);
        });
    }
}
