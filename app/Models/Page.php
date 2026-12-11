<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * CMS page (About Us, Privacy Policy, Terms...). Admin > Pages se edit hota hai.
 */
class Page extends Model
{
    // Ye pages site ke links me use hote hain, inka slug badalna/delete karna mana hai
    public const CORE = ['about-us', 'privacy-policy', 'terms-conditions'];

    protected $fillable = ['title', 'slug', 'content', 'image', 'meta_title', 'meta_description', 'show_in_footer', 'status'];

    protected $casts = ['show_in_footer' => 'boolean', 'status' => 'boolean'];

    public function getIsCoreAttribute()
    {
        return in_array($this->slug, self::CORE);
    }

    public function getUrlAttribute()
    {
        return match ($this->slug) {
            'about-us' => route('about'),
            'privacy-policy' => route('privacy.policy'),
            'terms-conditions' => route('terms.conditions'),
            default => route('page.show', $this->slug),
        };
    }

    /**
     * Content ko page pe dikhane se pehle saaf karo: script / event handlers / javascript: links hatao.
     * (Editor se aaya HTML hai, isliye {!! !!} se dikhate hain.)
     */
    public function getSafeContentAttribute()
    {
        $html = (string) $this->content;
        $html = preg_replace('#<(script|style|iframe|object|embed|form)\b[^>]*>.*?</\1>#is', '', $html);
        $html = preg_replace('#<(script|iframe|object|embed|form|input|button)\b[^>]*/?>#i', '', $html);
        $html = preg_replace('#\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)#i', '', $html);
        $html = preg_replace('#(href|src)\s*=\s*(["\']?)\s*javascript:[^"\'>\s]*\2#i', '$1="#"', $html);

        return $html;
    }

    // Footer ke links (cache)
    public static function footerLinks()
    {
        return Cache::rememberForever('footer_pages', fn () => self::where('status', 1)->where('show_in_footer', 1)
            ->orderBy('id')->get(['id', 'title', 'slug']));
    }

    protected static function booted()
    {
        static::saved(fn () => Cache::forget('footer_pages'));
        static::deleted(fn () => Cache::forget('footer_pages'));
    }
}
