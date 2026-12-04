<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brands;
use Illuminate\Http\Request;

class BrandsController extends Controller
{
    public function AllBrands()
    {
        $brands = Brands::latest()->paginate(10);
        return view('admin.brands.index', compact('brands'));;
    }

    public function brandCreate()
    {
        return view('admin/brands/create');
    }

    public function BrandStore(Request $request)
    {
        $request->validate([
            'brandname' => 'required|string|max:255',
            'brandslug' => 'required|string|max:255|unique:brands,brandslug',
            'brandimage' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|boolean',
            'homestatus' => 'required|boolean',
        ]);

        $brand = new Brands();

        $brand->brandname = $request->brandname;
        $brand->brandslug = $request->brandslug;
        $brand->status = $request->status;
        $brand->homestatus = $request->homestatus;

        if ($request->hasFile('brandimage')) {
            $brand->brandimage = $request->file('brandimage')
                ->store('brands', 'public');
        }

        $brand->save();

        return redirect()->route('admin.brands')
            ->with('success', 'Brand successfully added');
    }

    public function BrandEdit($slug)
    {
        $brand = Brands::where('brandslug', $slug)->firstOrFail();
        return view('admin.brands.update', compact('brand'));
    }

    public function BrandUpdate(Request $request, $slug)
    {
        $brand = Brands::where('brandslug', $slug)->firstOrFail();

        $request->validate([
            'brandname' => 'required|string|max:255',
            'brandslug' => 'required|string|max:255|unique:brands,brandslug,' . $brand->id,
            'brandimage' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|boolean',
            'homestatus' => 'required|boolean',
        ]);

        $brand->brandname = $request->brandname;
        $brand->brandslug = $request->brandslug;
        $brand->status = $request->status;
        $brand->homestatus = $request->homestatus;

        if ($request->hasFile('brandimage')) {
            $brand->brandimage = $request->file('brandimage')->store('brands', 'public');
        }

        $brand->save();

        return redirect()->route('admin.brands')
            ->with('success', 'Brand updated successfully!');
    }

    public function BrandDelete($slug)
    {
        $brand = Brands::where('brandslug', $slug)->firstOrFail();

        $brand->delete();

        return redirect()->route('admin.brands')
            ->with('success', 'Brand deleted successfully!');
    }
}