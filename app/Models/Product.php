<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'brand_id', 'name', 'slug', 'product_code', 'admin_type', 'type',
        'short_description', 'specification', 'description', 'in_stock', 'min_order_qty',
        'tags', 'upsells', 'cross_sells', 'base_price', 'mrp', 'sale_price',
        'discount_off_percentage', 'product_weight', 'product_video', 'product_image',
        'pdf_datasheet_url', 'dropdown_options', 'meta_title', 'meta_keyword',
        'meta_description', 'is_featured', 'is_bestseller', 'status',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'mrp' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'discount_off_percentage' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_bestseller' => 'boolean',
        'status' => 'boolean',
    ];

    protected static function booted()
    {
        // Discount khaali ho to MRP aur Sale Price se khud calculate kar lo
        static::saving(function (Product $product) {
            if ($product->discount_off_percentage === null && $product->mrp > 0 && $product->sale_price > 0
                && $product->sale_price < $product->mrp) {
                $product->discount_off_percentage = round((($product->mrp - $product->sale_price) / $product->mrp) * 100, 2);
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brands::class, 'brand_id');
    }

    public function colors()
    {
        return $this->belongsToMany(Color::class);
    }

    public function sizes()
    {
        return $this->belongsToMany(Size::class);
    }

    /**
     * Pehli image ka poora URL. product_image me http wala URL ho sakta hai
     * (import se) ya storage path (form se upload).
     */
    public function getImageUrlAttribute()
    {
        $first = trim(explode(',', (string) $this->product_image)[0]);

        if ($first === '') {
            return null;
        }

        return Str::startsWith($first, ['http://', 'https://']) ? $first : asset('storage/' . $first);
    }

    /**
     * Saari images ke URL (product_image me comma se kai images ho sakti hain).
     */
    public function getImagesAttribute()
    {
        return collect(explode(',', (string) $this->product_image))
            ->map(fn ($img) => trim($img))
            ->filter()
            ->map(fn ($img) => Str::startsWith($img, ['http://', 'https://']) ? $img : asset('storage/' . $img))
            ->values()
            ->all();
    }

    /**
     * "Model: MO; Sub Family: MO 18; Reference No: CS9" => ['Model' => 'MO', 'Sub Family' => 'MO 18', ...]
     * Jis hisse me ":" nahi hai wo bina label ke aata hai.
     */
    public function getSpecificationItemsAttribute()
    {
        $items = [];

        foreach (preg_split('/\s*[;\n]\s*/', (string) $this->specification) as $part) {
            if ($part === '') {
                continue;
            }
            [$label, $value] = array_pad(explode(':', $part, 2), 2, null);
            $value === null ? $items[] = ['label' => null, 'value' => trim($label)]
                            : $items[] = ['label' => trim($label), 'value' => trim($value)];
        }

        return $items;
    }

    // Sale price na ho to MRP hi price hai
    public function getPriceAttribute()
    {
        return $this->sale_price ?? $this->mrp;
    }

    /**
     * Import data me Base Price = GST ke bina, Sale Price = GST ke saath (base x 1.18).
     * Dono ho aur sale > base ho tabhi "excl. GST" price dikhate hain.
     */
    public function getPriceExclGstAttribute()
    {
        return $this->base_price > 0 && $this->sale_price > $this->base_price ? $this->base_price : null;
    }

    public function getGstAmountAttribute()
    {
        return $this->price_excl_gst ? round($this->sale_price - $this->base_price, 2) : null;
    }

    public function getHasDiscountAttribute()
    {
        return $this->mrp > 0 && $this->price > 0 && $this->price < $this->mrp;
    }

    public static function money($amount)
    {
        return $amount === null ? '' : '₹' . number_format((float) $amount, 2);
    }

    // Frontend pe sirf active products
    public function scopeActive(Builder $query)
    {
        return $query->where('status', 1);
    }

    /**
     * Unique slug banata hai. Same naam pe "-2", "-3" lagata hai.
     */
    public static function uniqueSlug($name, $ignoreId = null)
    {
        $base = Str::slug($name) ?: 'product';
        $slug = $base;
        $i = 2;

        while (self::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    /**
     * Saare filters ek jagah. Index page aur Export dono yahi use karte hain,
     * isliye jo list screen pe dikhti hai wahi export hoti hai.
     */
    public function scopeFilter(Builder $query, array $f)
    {
        $query
            ->when($f['search'] ?? null, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('product_code', 'like', "%{$search}%")
                        ->orWhere('tags', 'like', "%{$search}%");
                });
            })
            // Category select karne pe uski saari sub-categories ke products bhi aayenge
            ->when(array_filter((array) ($f['category'] ?? [])), function ($q, $ids) {
                $q->whereIn('category_id', Category::withDescendantIds($ids));
            })
            ->when(array_filter((array) ($f['brand'] ?? [])), fn ($q, $ids) => $q->whereIn('brand_id', $ids))
            ->when(array_filter((array) ($f['color'] ?? [])), fn ($q, $ids) => $q->whereHas('colors', fn ($c) => $c->whereIn('colors.id', $ids)))
            ->when(array_filter((array) ($f['size'] ?? [])), fn ($q, $ids) => $q->whereHas('sizes', fn ($s) => $s->whereIn('sizes.id', $ids)))
            ->when(isset($f['status']) && $f['status'] !== '', fn ($q) => $q->where('status', $f['status']))
            ->when(isset($f['featured']) && $f['featured'] !== '', fn ($q) => $q->where('is_featured', $f['featured']))
            ->when(isset($f['bestseller']) && $f['bestseller'] !== '', fn ($q) => $q->where('is_bestseller', $f['bestseller']))
            ->when(($f['stock'] ?? null) === 'in', fn ($q) => $q->where('in_stock', '>', 0))
            ->when(($f['stock'] ?? null) === 'out', fn ($q) => $q->where('in_stock', '<=', 0))
            ->when(is_numeric($f['min_price'] ?? null), fn ($q) => $q->where('sale_price', '>=', $f['min_price']))
            ->when(is_numeric($f['max_price'] ?? null), fn ($q) => $q->where('sale_price', '<=', $f['max_price']));

        $sorts = [
            'latest' => ['id', 'desc'],
            'oldest' => ['id', 'asc'],
            'name' => ['name', 'asc'],
            'name_desc' => ['name', 'desc'],
            'discount' => ['discount_off_percentage', 'desc'],
            'price_low' => ['sale_price', 'asc'],
            'price_high' => ['sale_price', 'desc'],
            'stock' => ['in_stock', 'asc'],
        ];
        [$col, $dir] = $sorts[$f['sort'] ?? 'latest'] ?? $sorts['latest'];

        return $query->orderBy($col, $dir);
    }
}
