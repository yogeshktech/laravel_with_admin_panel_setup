<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brands;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\Size;
use App\Support\Catalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class ShopController extends Controller
{
    /**
     * Teen URL isi method pe aate hain:
     *   /shop?q=..&brand[]=siemens&color[]=red&size[]=32a&min_price=..&max_price=..&in_stock=1&sort=..
     *   /category/{slug}   => us category (aur uski sub-categories) ke products
     *   /brand/{slug}      => us brand ke products
     * URL me hamesha SLUG aata hai; yahan slug ko id me badal ke Product::scopeFilter() ko dete hain.
     */
    public function allShop(Request $request, $slug = null)
    {
        $routeName = $request->route()->getName();

        // Category: /category/{slug} se, ya header search ke dropdown se (?category=slug)
        $categorySlug = $routeName === 'shop.category' ? $slug : $request->query('category');
        $currentCategory = $categorySlug
            ? Category::where('categoryslug', $categorySlug)->firstOrFail()
            : null;

        // Brand: /brand/{slug} wala brand + checkbox wale brands
        $brandSlugs = array_filter((array) $request->query('brand'));
        if ($routeName === 'shop.brand') {
            Brands::where('brandslug', $slug)->firstOrFail();
            $brandSlugs = array_unique(array_merge([$slug], $brandSlugs));
        }

        $brands = Brands::where('status', 1)
            ->withCount(['products' => fn ($q) => $q->where('status', 1)])
            ->having('products_count', '>', 0)
            ->orderBy('brandname')
            ->get(['id', 'brandname', 'brandslug']);
        $colors = Color::whereHas('products')->orderBy('colorname')->get(['id', 'colorname', 'colorslug']);
        $sizes = Size::whereHas('products')->orderBy('sizename')->get(['id', 'sizename', 'sizeslug']);

        $selected = [
            'brand' => array_values($brandSlugs),
            'color' => array_values(array_filter((array) $request->query('color'))),
            'size' => array_values(array_filter((array) $request->query('size'))),
        ];

        // slug => id. Galat slug ho to [0] (koi product match nahi karega)
        $toIds = fn ($items, $field, $slugs) => $slugs ? ($items->whereIn($field, $slugs)->pluck('id')->all() ?: [0]) : [];

        $filters = [
            'search' => $request->q,
            'category' => $currentCategory ? [$currentCategory->id] : [],
            'brand' => $toIds($brands, 'brandslug', $selected['brand']),
            'color' => $toIds($colors, 'colorslug', $selected['color']),
            'size' => $toIds($sizes, 'sizeslug', $selected['size']),
            'min_price' => $request->min_price,
            'max_price' => $request->max_price,
            'stock' => $request->boolean('in_stock') ? 'in' : null,
            'sort' => $request->sort ?? 'latest',
        ];

        $perPage = in_array((int) $request->per_page, [12, 24, 48]) ? (int) $request->per_page : 24;

        $products = Product::active()
            ->with(['category:id,categoryname', 'brand:id,brandname,brandslug'])
            ->filter($filters)
            ->paginate($perPage)
            ->withQueryString();

        // Filter form kahan submit ho: category page pe usi page pe, baaki sab /shop pe
        $formAction = $currentCategory ? route('shop.category', $currentCategory->categoryslug) : route('shop');

        $singleBrand = $routeName === 'shop.brand' && count($brandSlugs) === 1 ? $brands->firstWhere('brandslug', $slug) : null;

        return view('frontend.shop', [
            'products' => $products,
            'formAction' => $formAction,
            'selected' => $selected,
            'activeFilters' => $this->activeFilters($request, $formAction, $selected, $brands, $colors, $sizes),
            'currentCategory' => $currentCategory,
            'singleBrand' => $singleBrand,
            'sidebarCategories' => $this->sidebarCategories($currentCategory),
            'breadcrumbs' => $currentCategory ? $this->ancestors($currentCategory) : [],
            'brands' => $brands,
            'colors' => $colors,
            'sizes' => $sizes,
        ]);
    }

    public function productDetails($slug)
    {
        $product = Product::active()
            ->with(['category', 'brand', 'colors', 'sizes'])
            ->where('slug', $slug)
            ->firstOrFail();

        $cardRelations = ['brand:id,brandname,brandslug', 'category:id,categoryname'];

        // Same category ke products
        $related = $product->category_id
            ? Product::active()->with($cardRelations)
                ->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->limit(10)->get()
            : collect();

        // Same brand ke (dusri categories ke) products
        $sameBrand = $product->brand_id
            ? Product::active()->with($cardRelations)
                ->where('brand_id', $product->brand_id)
                ->where('id', '!=', $product->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->latest('id')
                ->limit(10)->get()
            : collect();

        return view('frontend.details', [
            'product' => $product,
            'related' => $related,
            'sameBrand' => $sameBrand,
            'breadcrumbs' => $product->category ? $this->ancestors($product->category) : [],
        ]);
    }

    /**
     * Product ka datasheet PDF apni site se dikhana (iframe me khul sake isliye).
     * Bahar wali site (X-Frame-Options: SAMEORIGIN) apni PDF dusri site ke iframe me nahi khulne deti,
     * isliye server ek baar PDF download karke storage/app/public/datasheets me rakh leta hai.
     */
    public function datasheet($slug)
    {
        $product = Product::active()->where('slug', $slug)->whereNotNull('pdf_datasheet_url')->firstOrFail();
        $source = trim($product->pdf_datasheet_url);

        // Admin se upload ki hui local file
        if (! str_starts_with($source, 'http')) {
            abort_unless(Storage::disk('public')->exists($source), 404);
            return response()->file(Storage::disk('public')->path($source), ['Content-Type' => 'application/pdf']);
        }

        $path = 'datasheets/' . md5($source) . '.pdf';
        $failKey = 'datasheet_failed_' . md5($source);

        if (! Storage::disk('public')->exists($path)) {
            // Pichhli baar fail hua tha to 1 din tak dobara try mat karo (page atke nahi)
            if (Cache::has($failKey)) {
                return $this->datasheetMissing($source);
            }

            try {
                $response = Http::timeout(10)->withUserAgent('Mozilla/5.0')->get($source);
            } catch (\Throwable $e) {
                $response = null;
            }

            if (! $response || ! $response->successful() || ! str_starts_with($response->body(), '%PDF')) {
                Cache::put($failKey, true, now()->addDay());
                return $this->datasheetMissing($source);
            }

            Storage::disk('public')->put($path, $response->body());
        }

        return response()->file(Storage::disk('public')->path($path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . basename(parse_url($source, PHP_URL_PATH)) . '"',
        ]);
    }

    private function datasheetMissing($source)
    {
        return response(
            '<div style="font-family:sans-serif;padding:40px;text-align:center;color:#555">'
            . '<p>Datasheet abhi available nahi hai.</p>'
            . '<p><a href="' . e($source) . '" target="_blank" rel="noopener">Original link try karo</a></p></div>',
            404
        );
    }

    // Purana /product-details link (bina slug) => shop pe bhej do
    public function oldDetails()
    {
        return redirect()->route('shop');
    }

    /**
     * Sidebar list: koi category chuni hai to uski sub-categories, warna main categories.
     * Count me sub-categories ke products bhi gine jaate hain (Catalog::categoryTotals).
     */
    private function sidebarCategories(?Category $current)
    {
        $totals = Catalog::categoryTotals();

        return Category::where('status', 1)
            ->where('parent_id', $current?->id)
            ->orderBy('categoryname')
            ->get(['id', 'parent_id', 'categoryname', 'categoryslug'])
            ->each(fn ($c) => $c->products_total = $totals[$c->id] ?? 0)
            ->filter(fn ($c) => $c->products_total > 0)
            ->sortByDesc('products_total')
            ->values();
    }

    /**
     * Lage hue filters ke "chips" (x dabane pe wo filter hat jaata hai).
     * @return array [['label' => 'Brand: Siemens', 'url' => '...'], ...]
     */
    private function activeFilters(Request $request, $base, array $selected, $brands, $colors, $sizes)
    {
        // /brand/x wala brand bhi query me aa jaata hai, to chip hatane pe /shop ka sahi URL banta hai
        $query = array_merge($request->except('page', 'category'), ['brand' => $selected['brand']]);
        $url = function (array $q) use ($base) {
            $q = array_filter($q, fn ($v) => $v !== null && $v !== '' && $v !== []);
            return $base . ($q ? '?' . http_build_query($q) : '');
        };
        $without = function ($key, $value = null) use ($query, $url) {
            if ($value === null) {
                unset($query[$key]);
            } else {
                $query[$key] = array_values(array_diff((array) ($query[$key] ?? []), [$value]));
            }
            return $url($query);
        };

        $chips = [];
        if ($request->filled('q')) {
            $chips[] = ['label' => 'Search: ' . $request->q, 'url' => $without('q')];
        }
        $lists = [
            'brand' => [$brands, 'brandslug', 'brandname'],
            'color' => [$colors, 'colorslug', 'colorname'],
            'size' => [$sizes, 'sizeslug', 'sizename'],
        ];
        foreach ($lists as $key => [$items, $slugField, $nameField]) {
            foreach ($selected[$key] as $slug) {
                if ($name = $items->firstWhere($slugField, $slug)?->$nameField) {
                    $chips[] = ['label' => ucfirst($key) . ': ' . $name, 'url' => $without($key, $slug)];
                }
            }
        }
        if ($request->filled('min_price') || $request->filled('max_price')) {
            $chips[] = [
                'label' => 'Price: ₹' . ($request->min_price ?: 0) . ' - ' . ($request->max_price ? '₹' . $request->max_price : 'any'),
                'url' => $url(array_diff_key($query, ['min_price' => 1, 'max_price' => 1])),
            ];
        }
        if ($request->boolean('in_stock')) {
            $chips[] = ['label' => 'In stock only', 'url' => $without('in_stock')];
        }

        return $chips;
    }

    // Category se upar root tak: [Main, Sub, Current]
    private function ancestors(Category $category)
    {
        $list = [];
        for ($c = $category; $c; $c = $c->parent) {
            array_unshift($list, $c);
        }

        return $list;
    }
}
