<?php

namespace App\Exports;

use App\Models\Category;
use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;

/**
 * Products export. Headings bilkul import wale hi hain, to exported file
 * edit karke wapas import kar sakte ho (Product Code se update hoga).
 * $templateOnly = true => sirf heading row (sample file).
 */
class ProductsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStrictNullComparison
{
    public const HEADINGS = [
        'Category Path', 'Brand', 'Admin Type', 'Product Name', 'Type', 'Short Description',
        'Specification', 'In Stock', 'Min Order Qty', 'Tags', 'Upsells', 'Cross Sells',
        'Product Code', 'Color', 'Size', 'Base Price', 'MRP', 'Sale Price',
        'discount_off_percentage', 'Product Weight', 'Product Video', 'Product Image',
        'PDF Datasheet URL', 'Dropdown Options', 'Description', 'Meta Title', 'Meta Keyword',
        'Meta Description', 'Is Featured', 'Is Bestseller', 'Status',
    ];

    private array $categoryPaths = [];

    public function __construct(private array $filters = [], private bool $templateOnly = false)
    {
        // Saari category paths ek baar me bana lo (har row pe parent query na ho)
        $all = Category::get(['id', 'parent_id', 'categoryname'])->keyBy('id');
        foreach ($all as $id => $category) {
            $names = [];
            for ($c = $category; $c; $c = $all[$c->parent_id] ?? null) {
                array_unshift($names, $c->categoryname);
            }
            $this->categoryPaths[$id] = implode(' > ', $names);
        }
    }

    public function query()
    {
        if ($this->templateOnly) {
            return Product::query()->whereRaw('1 = 0');
        }

        return Product::query()->with(['brand:id,brandname', 'colors:id,colorname', 'sizes:id,sizename'])
            ->filter($this->filters);
    }

    public function headings(): array
    {
        return self::HEADINGS;
    }

    public function map($p): array
    {
        $yesNo = fn ($v) => $v ? 'yes' : 'no';

        return [
            $this->categoryPaths[$p->category_id] ?? '',
            $p->brand?->brandname,
            $p->admin_type,
            $p->name,
            $p->type,
            $p->short_description,
            $p->specification,
            $p->in_stock,
            $p->min_order_qty,
            $p->tags,
            $p->upsells,
            $p->cross_sells,
            $p->product_code,
            $p->colors->pluck('colorname')->implode(', '),
            $p->sizes->pluck('sizename')->implode(', '),
            $p->base_price,
            $p->mrp,
            $p->sale_price,
            $p->discount_off_percentage,
            $p->product_weight,
            $p->product_video,
            $p->product_image,
            $p->pdf_datasheet_url,
            $p->dropdown_options,
            $p->description,
            $p->meta_title,
            $p->meta_keyword,
            $p->meta_description,
            $yesNo($p->is_featured),
            $yesNo($p->is_bestseller),
            $p->status ? 1 : 0,
        ];
    }
}
