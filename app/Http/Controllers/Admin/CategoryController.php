<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function AllCategory()
    {
        $categories = Category::tree();
        return view('admin.category.index', compact('categories'));
    }

    public function CategoryCreate()
    {
        $categories = Category::tree();
        return view('admin.category.create', compact('categories'));
    }

    public function CategoryStore(Request $request)
    {
        $request->validate([
            'parent_id' => 'nullable|exists:categories,id',
            'categoryname' => 'required|string|max:255',
            'categoryslug' => 'required|string|max:255|unique:categories,categoryslug',
            'categoryimage' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|boolean',
        ]);

        $category = new Category();

        $category->parent_id = $request->parent_id;
        $category->categoryname = $request->categoryname;
        $category->categoryslug = $request->categoryslug;
        $category->status = $request->status;

        if ($request->hasFile('categoryimage')) {
            $category->categoryimage = $request->file('categoryimage')
                ->store('categories', 'public');
        }

        $category->save();

        return redirect()->route('admin.category')
            ->with('success', 'Category successfully added');
    }

    public function CategoryEdit($slug)
    {
        $category = Category::where('categoryslug', $slug)->firstOrFail();

        // Khud ko aur apne children ko parent nahi bana sakte, isliye unhe hata diya
        $categories = Category::tree($category->id);

        return view('admin.category.update', compact('category', 'categories'));
    }

    public function CategoryUpdate(Request $request, $slug)
    {
        $category = Category::where('categoryslug', $slug)->firstOrFail();

        // Sirf wahi parent allowed hain jo dropdown me dikhte hain
        $allowedParents = Category::tree($category->id)->pluck('id')->all();

        $request->validate([
            'parent_id' => ['nullable', Rule::in($allowedParents)],
            'categoryname' => 'required|string|max:255',
            'categoryslug' => 'required|string|max:255|unique:categories,categoryslug,' . $category->id,
            'categoryimage' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|boolean',
        ]);

        $category->parent_id = $request->parent_id;
        $category->categoryname = $request->categoryname;
        $category->categoryslug = $request->categoryslug;
        $category->status = $request->status;

        if ($request->hasFile('categoryimage')) {
            if ($category->categoryimage) {
                Storage::disk('public')->delete($category->categoryimage);
            }
            $category->categoryimage = $request->file('categoryimage')
                ->store('categories', 'public');
        }

        $category->save();

        return redirect()->route('admin.category')
            ->with('success', 'Category updated successfully!');
    }

    public function CategoryDelete($slug)
    {
        $category = Category::where('categoryslug', $slug)->firstOrFail();

        // Jiske andar sub-category hai use delete nahi karne dete
        if ($category->children()->exists()) {
            return redirect()->route('admin.category')
                ->with('error', 'Pehle is category ki sub-categories delete ya move karo.');
        }

        if ($category->categoryimage) {
            Storage::disk('public')->delete($category->categoryimage);
        }

        $category->delete();

        return redirect()->route('admin.category')
            ->with('success', 'Category deleted successfully!');
    }
}
