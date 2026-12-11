<?php

namespace App\Imports;

use App\Models\Brands;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Support\Str;

/**
 * Ek-ek row ko product me save karta hai. File padhne aur progress ka kaam
 * App\Jobs\ImportProductsJob karta hai; ye class sirf "row => product" ka logic hai.
 *
 * - $row ki keys heading ka snake_case hain: "Category Path" => category_path,
 *   "PDF Datasheet URL" => pdf_datasheet_url, waghera.
 * - Product Code same ho to product UPDATE hota hai, warna naya CREATE.
 *   (Product Code khaali ho to same Product Name wala product update hota hai.)
 * - Brand / Color / Size / Category naam se dhoondhe jaate hain; na mile to ban jaate hain.
 * - Category Path "Wiring Devices > Switches > Modular" => 3 level nested categories.
 *   Agar Category Path khaali hai to Section / Subcategory / Child Category / Category
 *   columns se path banta hai.
 * - Color / Size me ek se zyada values comma (,) ya pipe (|) se de sakte ho.
 */
class ProductsImport
{
    // Memory cache: har row pe DB query na ho
    private array $brands = [];      // slug => id
    private array $colors = [];      // slug => id
    private array $sizes = [];       // slug => id
    private array $categories = [];  // "parentId|lowercase name" => id
    private array $categorySlugs = [];

    public function __construct()
    {
        $this->brands = Brands::pluck('id', 'brandslug')->all();
        $this->colors = Color::pluck('id', 'colorslug')->all();
        $this->sizes = Size::pluck('id', 'sizeslug')->all();

        foreach (Category::get(['id', 'parent_id', 'categoryname', 'categoryslug']) as $c) {
            $this->categories[($c->parent_id ?? 0) . '|' . mb_strtolower(trim($c->categoryname))] = $c->id;
            $this->categorySlugs[$c->categoryslug] = true;
        }
    }

    /**
     * "Category Path" => "category_path" (heading row ke naam ko array key banana)
     */
    public static function headingKey($heading)
    {
        return Str::slug(trim((string) $heading), '_');
    }

    /**
     * @return string 'created' | 'updated' | 'empty' (poori row khaali)
     * @throws \RuntimeException galat row pe (Job usse error list me daal deta hai)
     */
    public function importRow(array $row)
    {
        $name = $this->text($row['product_name'] ?? null);

        if (! $name) {
            if (! array_filter($row, fn ($v) => $v !== null && $v !== '')) {
                return 'empty';
            }
            throw new \RuntimeException('Product Name khaali hai, skip kiya.');
        }

        $code = $this->text($row['product_code'] ?? null);

        $data = [
            'name' => mb_substr($name, 0, 255),
            'category_id' => $this->categoryId($row),
            'brand_id' => $this->lookup($row['brand'] ?? null, $this->brands, Brands::class, 'brand'),
            'admin_type' => $this->short($row['admin_type'] ?? null),
            'type' => $this->short($row['type'] ?? null),
            'short_description' => $this->text($row['short_description'] ?? null),
            'specification' => $this->text($row['specification'] ?? null),
            'in_stock' => (int) $this->number($row['in_stock'] ?? 0),
            'min_order_qty' => max(1, (int) $this->number($row['min_order_qty'] ?? 1)),
            'tags' => $this->text($row['tags'] ?? null),
            'upsells' => $this->text($row['upsells'] ?? null),
            'cross_sells' => $this->text($row['cross_sells'] ?? null),
            'product_code' => $code,
            'base_price' => $this->number($row['base_price'] ?? null),
            'mrp' => $this->number($row['mrp'] ?? null),
            'sale_price' => $this->number($row['sale_price'] ?? null),
            'discount_off_percentage' => $this->number($row['discount_off_percentage'] ?? null),
            'product_weight' => $this->short($row['product_weight'] ?? null),
            'product_video' => $this->text($row['product_video'] ?? null),
            'product_image' => $this->text(str_replace('|', ',', (string) ($row['product_image'] ?? ''))),
            'pdf_datasheet_url' => $this->text($row['pdf_datasheet_url'] ?? null),
            'dropdown_options' => $this->text($row['dropdown_options'] ?? null),
            'description' => $this->text($row['description'] ?? null),
            'meta_title' => $this->short($row['meta_title'] ?? null),
            'meta_keyword' => $this->text($row['meta_keyword'] ?? null),
            'meta_description' => $this->text($row['meta_description'] ?? null),
            'is_featured' => $this->bool($row['is_featured'] ?? null, false),
            'is_bestseller' => $this->bool($row['is_bestseller'] ?? null, false),
            'status' => $this->bool($row['status'] ?? null, true),
        ];

        // Code ho to code se match, warna (bina code wale products me) naam se match
        $product = $code
            ? Product::where('product_code', $code)->first()
            : Product::whereNull('product_code')->where('name', $name)->first();

        if ($product) {
            $product->update($data);
            $result = 'updated';
        } else {
            $data['slug'] = Product::uniqueSlug($name);
            $product = Product::create($data);
            $result = 'created';
        }

        $product->colors()->sync($this->manyIds($row['color'] ?? null, $this->colors, Color::class, 'color'));
        $product->sizes()->sync($this->manyIds($row['size'] ?? null, $this->sizes, Size::class, 'size'));

        return $result;
    }

    /**
     * Category Path se last (sabse andar wali) category ki id. Beech ki categories bhi ban jaati hain.
     */
    private function categoryId(array $row)
    {
        $path = $this->text($row['category_path'] ?? null);

        $parts = $path
            ? preg_split('/\s*(?:>|»)\s*/u', $path)
            : [$row['section'] ?? null, $row['subcategory'] ?? null, $row['child_category'] ?? null, $row['category'] ?? null];

        $parts = array_values(array_filter(array_map(fn ($p) => $this->text($p), $parts)));

        $parentId = null;
        $slugParts = [];

        foreach ($parts as $name) {
            $slugParts[] = Str::slug($name);
            $key = ($parentId ?? 0) . '|' . mb_strtolower($name);

            if (! isset($this->categories[$key])) {
                // Slug globally unique hai, isliye parent ka naam bhi slug me jodte hain
                $slug = $base = implode('-', $slugParts) ?: 'category';
                for ($i = 2; isset($this->categorySlugs[$slug]); $i++) {
                    $slug = $base . '-' . $i;
                }

                $this->categories[$key] = Category::create([
                    'parent_id' => $parentId,
                    'categoryname' => $name,
                    'categoryslug' => $slug,
                    'status' => 1,
                ])->id;
                $this->categorySlugs[$slug] = true;
            }

            $parentId = $this->categories[$key];
        }

        return $parentId;
    }

    /**
     * Naam se id dhoondo (slug se match), na mile to naya record banao.
     * $prefix = 'brand' => brandname / brandslug columns.
     */
    private function lookup($value, array &$cache, string $model, string $prefix)
    {
        $name = $this->text($value);
        if (! $name) {
            return null;
        }

        $slug = Str::slug($name) ?: md5($name);

        if (! isset($cache[$slug])) {
            $cache[$slug] = $model::create([
                $prefix . 'name' => $name,
                $prefix . 'slug' => $slug,
                'status' => 1,
            ])->id;
        }

        return $cache[$slug];
    }

    private function manyIds($value, array &$cache, string $model, string $prefix)
    {
        $ids = [];
        foreach (preg_split('/\s*[,|]\s*/', (string) $value) as $name) {
            if ($id = $this->lookup($name, $cache, $model, $prefix)) {
                $ids[] = $id;
            }
        }

        return array_unique($ids);
    }

    private function text($value)
    {
        if ($value instanceof \DateTimeInterface) {
            $value = $value->format('Y-m-d');
        }
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    // varchar(255) column ke liye
    private function short($value)
    {
        $value = $this->text($value);

        return $value === null ? null : mb_substr($value, 0, 255);
    }

    /** "₹1,250.00", "-46.00% OFF", 1250 => 1250.00 */
    private function number($value)
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_numeric($value)) {
            return abs((float) $value);
        }

        $clean = preg_replace('/[^0-9.]/', '', (string) $value);

        return is_numeric($clean) ? (float) $clean : null;
    }

    private function bool($value, bool $default)
    {
        $value = mb_strtolower(trim((string) $value));
        if ($value === '') {
            return $default;
        }

        return in_array($value, ['1', 'yes', 'y', 'true', 'active', 'on'], true);
    }
}
