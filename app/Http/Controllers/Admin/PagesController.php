<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * CMS pages: About Us, Privacy Policy, Terms & Conditions + jo bhi naye page chahiye.
 */
class PagesController extends Controller
{
    public function index()
    {
        return view('admin.pages.index', ['pages' => Page::orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.pages.form', ['page' => new Page(['status' => 1, 'show_in_footer' => 1])]);
    }

    public function store(Request $request)
    {
        $page = new Page();
        $this->save($request, $page);

        return redirect()->route('admin.pages')->with('success', 'Page ban gaya.');
    }

    public function edit($id)
    {
        return view('admin.pages.form', ['page' => Page::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $this->save($request, Page::findOrFail($id));

        return redirect()->route('admin.pages')->with('success', 'Page update ho gaya.');
    }

    public function destroy($id)
    {
        $page = Page::findOrFail($id);
        if ($page->is_core) {
            return back()->with('error', 'Ye page site ke main links me use hota hai, delete nahi ho sakta. Chahein to status Inactive kar dein.');
        }
        if ($page->image) {
            Storage::disk('public')->delete($page->image);
        }
        $page->delete();

        return back()->with('success', 'Page delete ho gaya.');
    }

    private function save(Request $request, Page $page)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('pages', 'slug')->ignore($page->id)],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
        ]);

        // Main pages ka slug fix rehta hai (links unhi pe bane hain)
        if ($page->is_core) {
            $data['slug'] = $page->slug;
        } else {
            $data['slug'] = Str::slug($data['slug'] ?? '' ?: $data['title']);
        }

        $data['status'] = $request->boolean('status');
        $data['show_in_footer'] = $request->boolean('show_in_footer');

        unset($data['image']);
        if ($request->hasFile('image')) {
            if ($page->image) {
                Storage::disk('public')->delete($page->image);
            }
            $data['image'] = $request->file('image')->store('pages', 'public');
        } elseif ($request->boolean('remove_image') && $page->image) {
            Storage::disk('public')->delete($page->image);
            $data['image'] = null;
        }

        $page->fill($data)->save();
    }
}
