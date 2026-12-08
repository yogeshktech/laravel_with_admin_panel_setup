<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;

class SliderController extends Controller
{
    public function AllSlide()
    {
        $sliders = Slider::latest()->paginate(10);
        return view('admin/sliders/index',compact('sliders'));
    }

    public function AddSlide()
    {
        return view('admin/sliders/create');
    }

    public function SliderStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slideslug' => 'required|string|max:255|unique:sliders,slideslug',
            'tagline' => 'required|string|max:255',
            'subtitle' => 'required|string|max:255',
            'link' => 'required|string|max:255',
            'slideimage' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|boolean',
        ]);

        $slider = new Slider();

        $slider->title = $request->title;
        $slider->tagline = $request->tagline;
        $slider->slideslug = $request->slideslug;
        $slider->subtitle = $request->subtitle;
        $slider->link = $request->link;
        $slider->status = $request->status;

        if ($request->hasFile('slideimage')) {
            $slider->slideimage = $request->file('slideimage')
                ->store('slider', 'public');
        }

        $slider->save();

        return redirect()->route('admin.slider')
            ->with('success', 'Slider successfully added');
    }

    public function EditSlide($slug)
    {
        $slide = Slider::where('slideslug', $slug)->firstOrFail();
        return view('admin/sliders/update', compact('slide'));
    }

   public function SlideUpdate(Request $request, $slug)
    {
        $slider = Slider::where('slideslug', $slug)->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:255',
            'slideslug' => 'required|string|max:255|unique:sliders,slideslug,' . $slider->id,
            'tagline' => 'required|string|max:255',
            'subtitle' => 'required|string|max:255',
            'link' => 'nullable|string|max:255',
            'slideimage' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|boolean',
        ]);

        $slider->title = $request->title;
        $slider->slideslug = $request->slideslug;
        $slider->tagline = $request->tagline;
        $slider->subtitle = $request->subtitle;
        $slider->link = $request->link;
        $slider->status = $request->status;

        if ($request->hasFile('slideimage')) {

            // Delete old image
            if ($slider->slideimage && \Storage::disk('public')->exists($slider->slideimage)) {
                \Storage::disk('public')->delete($slider->slideimage);
            }

            $slider->slideimage = $request->file('slideimage')
                ->store('slider', 'public');
        }

        $slider->save();

        return redirect()->route('admin.slider')
            ->with('success', 'Slider updated successfully!');
    }

    public function SliderDelete($slug)
    {
         $slide = Slider::where('slideslug', $slug)->firstOrFail();

        $slide->delete();

        return redirect()->route('admin.slider')
            ->with('success', 'Slider deleted successfully!');
    }
}