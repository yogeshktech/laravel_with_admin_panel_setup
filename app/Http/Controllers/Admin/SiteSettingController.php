<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Website ki settings: logo, favicon, contact details, social links, header/footer text, SEO.
 */
class SiteSettingController extends Controller
{
    public function edit()
    {
        return view('admin.site-settings.index', ['s' => Setting::allValues()]);
    }

    public function update(Request $request)
    {
        $url = ['nullable', 'url', 'max:500'];
        $text = ['nullable', 'string', 'max:255'];

        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:100'],
            'tagline' => $text,
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'footer_logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:ico,png,jpg,jpeg,svg', 'max:512'],

            'phone' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'working_hours' => $text,
            'map_embed_url' => ['nullable', 'url', 'max:2000', 'starts_with:https://www.google.com/maps/embed'],
            'gstin' => ['nullable', 'string', 'max:20'],

            'facebook' => $url, 'instagram' => $url, 'twitter' => $url, 'youtube' => $url, 'linkedin' => $url,

            'topbar_text_1' => $text, 'topbar_text_2' => $text, 'topbar_text_3' => $text,
            'hero_title' => $text,
            'hero_subtitle' => ['nullable', 'string', 'max:1000'],
            'footer_about' => ['nullable', 'string', 'max:1000'],
            'copyright' => $text,

            'meta_title' => $text,
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'contact_notify_email' => ['nullable', 'email', 'max:255'],
        ], [
            'map_embed_url.starts_with' => 'Google Maps ka "Embed a map" wala link daalein (https://www.google.com/maps/embed?...).',
        ]);

        // Images: nayi upload ho to purani hatao; "remove" tick ho to hatao
        foreach (Setting::IMAGE_KEYS as $key) {
            unset($data[$key]);
            $old = Setting::get($key);

            if ($request->hasFile($key)) {
                $data[$key] = $request->file($key)->store('settings', 'public');
            } elseif ($request->boolean("remove_$key")) {
                $data[$key] = null;
            } else {
                continue;
            }

            if ($old) {
                Storage::disk('public')->delete($old);
            }
        }

        Setting::set($data);

        return redirect()->route('admin.site.settings')->with('success', 'Settings save ho gayi.');
    }
}
