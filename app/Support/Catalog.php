<?php

namespace App\Support;

use App\Models\Brands;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;

/**
 * Frontend ke liye category / brand data (header menu, footer, home, shop sidebar).
 * Har page pe ye queries na chalein isliye 10 minute cache hota hai.
 * Product add/update/delete/import ke baad Catalog::flush() cache saaf karta hai.
 */
class Catalog
{
    private const TTL = 600; // seconds

    /**
     * [category_id => active products count] — child ke products parent me bhi gine jaate hain.
     */
    public static function categoryTotals()
    {
        return Cache::remember(self::key('category_totals'), self::TTL, function () {
            $parents = Category::pluck('parent_id', 'id');

            $direct = Product::active()->whereNotNull('category_id')
                ->selectRaw('category_id, count(*) as total')
                ->groupBy('category_id')
                ->pluck('total', 'category_id');

            $totals = [];
            foreach ($direct as $categoryId => $count) {
                for ($id = $categoryId; $id; $id = $parents[$id] ?? null) {
                    $totals[$id] = ($totals[$id] ?? 0) + $count;
                }
            }

            return $totals;
        });
    }

    /**
     * Header mega menu: sabse zyada products wali main categories + unki sub-categories.
     */
    public static function menuCategories($limit = 12)
    {
        return Cache::remember(self::key("menu.$limit"), self::TTL, function () use ($limit) {
            $totals = self::categoryTotals();
            $all = Category::where('status', 1)->orderBy('categoryname')
                ->get(['id', 'parent_id', 'categoryname', 'categoryslug']);

            $withTotal = fn ($c) => tap($c, fn ($c) => $c->products_total = $totals[$c->id] ?? 0);

            return $all->whereNull('parent_id')
                ->map($withTotal)
                ->filter(fn ($c) => $c->products_total > 0)
                ->sortByDesc('products_total')
                ->take($limit)
                ->map(function ($main) use ($all, $withTotal) {
                    $main->menu_children = $all->where('parent_id', $main->id)
                        ->map($withTotal)
                        ->filter(fn ($c) => $c->products_total > 0)
                        ->sortByDesc('products_total')
                        ->take(8)
                        ->values();

                    return $main;
                })
                ->values();
        });
    }

    /**
     * Home page "Shop by Category" tiles: har category ke saath ek product ki image.
     */
    public static function categoryTiles($limit = 12)
    {
        return Cache::remember(self::key("tiles.$limit"), self::TTL, function () use ($limit) {
            return self::menuCategories($limit)->map(function ($category) {
                $ids = Category::withDescendantIds([$category->id]);
                $category->tile_image = Product::active()->whereIn('category_id', $ids)
                    ->whereNotNull('product_image')->value('product_image');

                return $category;
            });
        });
    }

    /**
     * Sabse zyada products wale brands.
     */
    public static function topBrands($limit = 12)
    {
        return Cache::remember(self::key("brands.$limit"), self::TTL, function () use ($limit) {
            return Brands::where('status', 1)
                ->whereHas('products', fn ($q) => $q->where('status', 1))
                ->withCount(['products' => fn ($q) => $q->where('status', 1)])
                ->orderByDesc('products_count')
                ->limit($limit)
                ->get(['id', 'brandname', 'brandslug', 'brandimage']);
        });
    }

    /**
     * Saari keys me ek "version" number hota hai. flush() version badha deta hai,
     * to purani cached values apne aap bekaar ho jaati hain (har key alag se delete nahi karni padti).
     */
    private static function key($name)
    {
        return 'catalog.v' . Cache::get('catalog.version', 1) . '.' . $name;
    }

    public static function flush()
    {
        Cache::forever('catalog.version', Cache::get('catalog.version', 1) + 1);
    }
}
