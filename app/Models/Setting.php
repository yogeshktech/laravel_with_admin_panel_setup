<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Website settings (key => value), cache me rakhi jaati hain.
 *
 *   Setting::get('site_name');            // value (na ho to DEFAULTS se)
 *   Setting::image('logo', 'frontend/assets/images/logo.png');  // image ka URL
 *   Setting::set(['phone' => '...']);      // save + cache clear
 *
 * Views me: $site['phone'], $site['logo_url'] ... (AppServiceProvider share karta hai)
 */
class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    // Admin ne kuch save na kiya ho to ye dikhega
    public const DEFAULTS = [
        'site_name' => 'Electrical Store',
        'tagline' => 'Electrical & Industrial Products, All in One Place',
        'logo' => null,
        'footer_logo' => null,
        'favicon' => null,

        'phone' => null,
        'whatsapp' => null,
        'email' => null,
        'address' => null,
        'working_hours' => 'Mon - Sat: 10:00 AM - 7:00 PM',
        'map_embed_url' => null,
        'gstin' => null,

        'facebook' => null,
        'instagram' => null,
        'twitter' => null,
        'youtube' => null,
        'linkedin' => null,

        'topbar_text_1' => '100% Genuine Products',
        'topbar_text_2' => 'GST Invoice Available',
        'topbar_text_3' => 'Pan India Delivery',

        'hero_title' => 'Electrical & Industrial Products, All in One Place',
        'hero_subtitle' => 'Switchgear, control gear, wires & cables, wiring devices, lighting and more from top brands, at the best prices, with fast delivery.',

        'footer_about' => null,
        'copyright' => null,

        'meta_title' => null,
        'meta_description' => null,
        'meta_keywords' => null,

        'contact_notify_email' => null,
    ];

    public const IMAGE_KEYS = ['logo', 'footer_logo', 'favicon'];

    private const CACHE_KEY = 'site_settings';

    public static function allValues()
    {
        $saved = Cache::rememberForever(self::CACHE_KEY, fn () => self::pluck('value', 'key')->all());

        // khaali string bhi "set nahi" maano, taaki default dikhe
        $saved = array_filter($saved, fn ($v) => $v !== null && $v !== '');

        return array_merge(self::DEFAULTS, $saved);
    }

    public static function get($key, $default = null)
    {
        return self::allValues()[$key] ?? $default;
    }

    public static function image($key, $fallback = null)
    {
        $path = self::get($key);

        return $path ? asset('storage/' . $path) : ($fallback ? asset($fallback) : null);
    }

    public static function set(array $values)
    {
        foreach ($values as $key => $value) {
            self::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Views ke liye: saari settings + images ke URL + kaam ki cheezein.
     */
    public static function forViews()
    {
        $s = self::allValues();
        $s['logo_url'] = self::image('logo', 'frontend/assets/images/logo.png');
        $s['footer_logo_url'] = self::image('footer_logo') ?? $s['logo_url'];
        $s['favicon_url'] = self::image('favicon', 'frontend/assets/images/favicon.ico');
        $s['phone_link'] = $s['phone'] ? 'tel:' . preg_replace('/[^0-9+]/', '', $s['phone']) : null;
        $s['whatsapp_link'] = $s['whatsapp'] ? 'https://wa.me/' . preg_replace('/[^0-9]/', '', $s['whatsapp']) : null;
        $s['copyright'] = $s['copyright'] ?: '© ' . date('Y') . ' ' . $s['site_name'] . '. All rights reserved.';
        $s['socials'] = array_filter([
            'facebook' => $s['facebook'], 'instagram' => $s['instagram'], 'twitter' => $s['twitter'],
            'youtube' => $s['youtube'], 'linkedin' => $s['linkedin'],
        ]);

        return $s;
    }
}
