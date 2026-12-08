<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Size;

class SizeController extends Controller
{
     public function AllSizes()
    {
        $sizes = Size::latest()->paginate(10);
        return view('admin.sizes.index', compact('sizes'));;
    }

    public function SizeCreate()
    {
        return view('admin/Sizes/create');
    }

    public function SizeStore(Request $request)
    {
        $request->validate([
            'sizename' => 'required|string|max:255',
            'sizeslug' => 'required|string|max:255|unique:sizes,sizeslug',
            'status' => 'required|boolean',
        ]);

        $size = new Size();

        $size->sizename = $request->sizename;
        $size->sizeslug = $request->sizeslug;
        $size->status = $request->status;
        $size->save();

        return redirect()->route('admin.sizes')
            ->with('success', 'Size successfully added');
    }

    public function SizeEdit($slug)
    {
        $size = Size::where('sizeslug', $slug)->firstOrFail();
        return view('admin.sizes.update', compact('size'));
    }

    public function SizeUpdate(Request $request, $slug)
    {
        $size = Size::where('sizeslug', $slug)->firstOrFail();

        $request->validate([
            'sizename' => 'required|string|max:255',
            'sizeslug' => 'required|string|max:255|unique:sizes,sizeslug,' . $size->id,
            'status' => 'required|boolean',
        ]);

        $size->sizename = $request->sizename;
        $size->sizeslug = $request->sizeslug;
        $size->status = $request->status;

        $size->save();

        return redirect()->route('admin.sizes')
            ->with('success', 'Size updated successfully!');
    }

    public function SizeDelete($slug)
    {
        $size = Size::where('sizeslug', $slug)->firstOrFail();

        $size->delete();

        return redirect()->route('admin.sizes')
            ->with('success', 'Size deleted successfully!');
    }
    
}