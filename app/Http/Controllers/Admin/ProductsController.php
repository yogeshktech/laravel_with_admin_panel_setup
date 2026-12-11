<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ProductsExport;
use App\Http\Controllers\Controller;
use App\Jobs\ImportProductsJob;
use App\Models\Brands;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductImport;
use App\Models\Size;
use App\Support\Catalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class ProductsController extends Controller
{
    // Filter form ke saare fields (index + export dono me same)
    private const FILTERS = [
        'search', 'category', 'brand', 'color', 'size', 'status', 'featured',
        'bestseller', 'stock', 'min_price', 'max_price', 'sort',
    ];

    public function AllProducts(Request $request)
    {
        $filters = $request->only(self::FILTERS);
        $perPage = in_array($request->per_page, ['10', '25', '50', '100']) ? (int) $request->per_page : 10;

        $products = Product::with(['category:id,categoryname', 'brand:id,brandname', 'colors:id,colorname', 'sizes:id,sizename'])
            ->filter($filters)
            ->paginate($perPage)
            ->withQueryString(); // page 2 pe bhi filters bane rahein

        // Chal raha import, ya abhi-abhi (10 min me) khatam hua import => progress box dikhao
        $lastImport = ProductImport::latest('id')->first();
        if ($lastImport && ! $lastImport->isRunning() && $lastImport->updated_at->lt(now()->subMinutes(10))) {
            $lastImport = null;
        }

        return view('admin.products.index', array_merge(
            compact('products', 'filters', 'lastImport'),
            $this->dropdowns()
        ));
    }

    public function create()
    {
        return view('admin.products.create', array_merge(['product' => new Product()], $this->dropdowns()));
    }

    public function ProductStore(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = Product::uniqueSlug($request->filled('slug') ? $request->slug : $request->name);

        $product = Product::create($data);
        $product->colors()->sync($request->input('colors', []));
        $product->sizes()->sync($request->input('sizes', []));

        Catalog::flush(); // frontend menu/counts refresh

        return redirect()->route('admin.products')->with('success', 'Product successfully added');
    }

    public function ProductEdit($slug)
    {
        $product = Product::with('colors:id', 'sizes:id')->where('slug', $slug)->firstOrFail();

        return view('admin.products.update', array_merge(compact('product'), $this->dropdowns()));
    }

    public function ProductUpdate(Request $request, $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        $oldImage = $product->product_image;
        $data = $this->validated($request, $product);
        $data['slug'] = Product::uniqueSlug($request->filled('slug') ? $request->slug : $request->name, $product->id);

        $product->update($data);
        $product->colors()->sync($request->input('colors', []));
        $product->sizes()->sync($request->input('sizes', []));

        // Nayi image upload hui to purani local file delete karo (URL wali ko nahi)
        if ($request->hasFile('image_file')) {
            $this->deleteLocalImage($oldImage);
        }

        Catalog::flush(); // frontend menu/counts refresh

        return redirect()->route('admin.products')->with('success', 'Product updated successfully!');
    }

    public function ProductDelete($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        $this->deleteLocalImage($product->product_image);
        $product->delete(); // color/size pivot rows cascade se khud delete

        Catalog::flush(); // frontend menu/counts refresh

        return redirect()->back()->with('success', 'Product deleted successfully!');
    }

    public function ProductBulkDelete(Request $request)
    {
        $request->validate(['ids' => 'required|array', 'ids.*' => 'integer']);

        $products = Product::whereIn('id', $request->ids)->get();
        foreach ($products as $product) {
            $this->deleteLocalImage($product->product_image);
            $product->delete();
        }

        Catalog::flush(); // frontend menu/counts refresh

        return redirect()->back()->with('success', $products->count() . ' products deleted successfully!');
    }

    public function ProductImport(Request $request)
    {
        $request->validate([
            // .xls (purana Excel format) support nahi hai; Excel me "Save As .xlsx" kar lo
            'file' => 'required|file|mimes:xlsx,csv,txt|max:51200', // 50 MB
        ], [
            'file.mimes' => 'Sirf .xlsx ya .csv file chalegi.',
        ]);

        // Ek time pe ek hi import (do saath chalenge to same products pe takrayenge)
        if (ProductImport::whereIn('status', ['pending', 'counting', 'processing'])->exists()) {
            return redirect()->route('admin.products')
                ->withErrors(['file' => 'Ek import pehle se chal raha hai, uske khatam hone ka wait karo.']);
        }

        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension()) === 'csv' ? 'csv' : 'xlsx';

        $import = ProductImport::create([
            'user_id' => auth()->id(),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $file->storeAs('imports', uniqid('products_') . '.' . $extension, 'local'),
            'status' => 'pending',
        ]);

        // Background me chalega (php artisan queue:work). Page turant wapas aa jata hai.
        ImportProductsJob::dispatch($import->id);

        return redirect()->route('admin.products')
            ->with('success', 'Import shuru ho gaya. Progress neeche dikh raha hai.');
    }

    // Progress bar har 2 second me ye JSON maangta hai
    public function ProductImportStatus($id)
    {
        return response()->json(ProductImport::findOrFail($id)->toStatusArray());
    }

    public function ProductExport(Request $request)
    {
        $format = $request->format === 'csv' ? 'csv' : 'xlsx';

        return Excel::download(
            new ProductsExport($request->only(self::FILTERS)),
            'products-' . now()->format('Y-m-d-His') . '.' . $format
        );
    }

    public function ProductSample()
    {
        return Excel::download(new ProductsExport([], true), 'products-import-sample.xlsx');
    }

    // ---------------------------------------------------------------

    private function dropdowns()
    {
        return [
            'categories' => Category::tree(),
            'brands' => Brands::orderBy('brandname')->get(['id', 'brandname']),
            'colors' => Color::orderBy('colorname')->get(['id', 'colorname']),
            'sizes' => Size::orderBy('sizename')->get(['id', 'sizename']),
        ];
    }

    private function validated(Request $request, ?Product $product = null)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'product_code' => ['nullable', 'string', 'max:255', Rule::unique('products', 'product_code')->ignore($product?->id)],
            'category_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'colors' => 'nullable|array',
            'colors.*' => 'exists:colors,id',
            'sizes' => 'nullable|array',
            'sizes.*' => 'exists:sizes,id',
            'admin_type' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'specification' => 'nullable|string',
            'description' => 'nullable|string',
            'in_stock' => 'required|integer|min:0',
            'min_order_qty' => 'required|integer|min:1',
            'tags' => 'nullable|string',
            'upsells' => 'nullable|string',
            'cross_sells' => 'nullable|string',
            'base_price' => 'nullable|numeric|min:0',
            'mrp' => 'nullable|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'discount_off_percentage' => 'nullable|numeric|min:0|max:100',
            'product_weight' => 'nullable|string|max:255',
            'product_video' => 'nullable|string',
            'product_image' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'pdf_datasheet_url' => 'nullable|string',
            'dropdown_options' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_keyword' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'is_featured' => 'required|boolean',
            'is_bestseller' => 'required|boolean',
            'status' => 'required|boolean',
        ]);

        // Upload ki gayi image, URL wale field se zyada priority leti hai
        if ($request->hasFile('image_file')) {
            $data['product_image'] = $request->file('image_file')->store('products', 'public');
        }

        unset($data['image_file'], $data['colors'], $data['sizes'], $data['slug']);

        return $data;
    }

    private function deleteLocalImage($path)
    {
        if ($path && ! str_starts_with($path, 'http') && ! str_contains($path, ',')) {
            Storage::disk('public')->delete($path);
        }
    }
}
