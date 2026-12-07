<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Color;

class ColorController extends Controller
{
     public function AllColors()
    {
        $colors = Color::latest()->paginate(10);
        return view('admin.colors.index', compact('colors'));;
    }

    public function ColorCreate()
    {
        return view('admin/colors/create');
    }

    public function ColorStore(Request $request)
    {
        $request->validate([
            'colorname' => 'required|string|max:255',
            'colorslug' => 'required|string|max:255|unique:colors,colorslug',
            'status' => 'required|boolean',
        ]);

        $color = new Color();

        $color->colorname = $request->colorname;
        $color->colorslug = $request->colorslug;
        $color->status = $request->status;
        $color->save();

        return redirect()->route('admin.colors')
            ->with('success', 'Color successfully added');
    }

    public function ColorEdit($slug)
    {
        $color = Color::where('colorslug', $slug)->firstOrFail();
        return view('admin.colors.update', compact('color'));
    }

    public function ColorUpdate(Request $request, $slug)
    {
        $color = Color::where('colorslug', $slug)->firstOrFail();

        $request->validate([
            'colorname' => 'required|string|max:255',
            'colorslug' => 'required|string|max:255|unique:colors,colorslug,' . $color->id,
            'status' => 'required|boolean',
        ]);

        $color->colorname = $request->colorname;
        $color->colorslug = $request->colorslug;
        $color->status = $request->status;

        $color->save();

        return redirect()->route('admin.colors')
            ->with('success', 'Color updated successfully!');
    }

    public function ColorDelete($slug)
    {
        $color = Color::where('colorslug', $slug)->firstOrFail();

        $color->delete();

        return redirect()->route('admin.colors')
            ->with('success', 'Color deleted successfully!');
    }
}
