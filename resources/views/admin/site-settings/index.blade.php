@extends('admin.layouts.layout')

@section('title', 'Site Settings')

@php
    $v = fn ($key) => old($key, $s[$key] ?? '');

    // [key, label, type, placeholder]
    $groups = [
        'General' => [
            ['site_name', 'Website Name *', 'text', 'My Electrical Store'],
            ['tagline', 'Tagline', 'text', 'Electrical & Industrial Products'],
        ],
        'Contact Details (header, footer, contact page)' => [
            ['phone', 'Phone', 'text', '+91 98765 43210'],
            ['whatsapp', 'WhatsApp Number', 'text', '919876543210'],
            ['email', 'Email', 'email', 'sales@example.com'],
            ['working_hours', 'Working Hours', 'text', 'Mon - Sat: 10 AM - 7 PM'],
            ['gstin', 'Company GSTIN', 'text', '08ABCDE1234F1Z5'],
            ['address', 'Address', 'textarea', 'Shop no, Street, City, State - Pincode'],
            ['map_embed_url', 'Google Map Embed URL', 'url', 'https://www.google.com/maps/embed?pb=...'],
            ['contact_notify_email', 'Contact form ke messages is email pe bhi bhejo', 'email', 'owner@example.com'],
        ],
        'Social Links' => [
            ['facebook', 'Facebook', 'url', 'https://facebook.com/...'],
            ['instagram', 'Instagram', 'url', 'https://instagram.com/...'],
            ['twitter', 'X / Twitter', 'url', 'https://x.com/...'],
            ['youtube', 'YouTube', 'url', 'https://youtube.com/...'],
            ['linkedin', 'LinkedIn', 'url', 'https://linkedin.com/company/...'],
        ],
        'Header & Home Page' => [
            ['topbar_text_1', 'Top Bar Text 1', 'text', ''],
            ['topbar_text_2', 'Top Bar Text 2', 'text', ''],
            ['topbar_text_3', 'Top Bar Text 3', 'text', ''],
            ['hero_title', 'Home Banner Title', 'text', ''],
            ['hero_subtitle', 'Home Banner Text', 'textarea', ''],
        ],
        'Footer' => [
            ['footer_about', 'Footer About Text', 'textarea', 'Company ke baare me 1-2 line'],
            ['copyright', 'Copyright Text (khaali = auto)', 'text', '© 2026 My Store. All rights reserved.'],
        ],
        'SEO (default)' => [
            ['meta_title', 'Meta Title', 'text', ''],
            ['meta_description', 'Meta Description', 'textarea', ''],
            ['meta_keywords', 'Meta Keywords', 'text', 'mcb, switchgear, cables'],
        ],
    ];
    $images = [
        ['logo', 'Header Logo', 'png, jpg, webp, svg · max 2MB'],
        ['footer_logo', 'Footer Logo (khaali = header logo)', 'png, jpg, webp, svg · max 2MB'],
        ['favicon', 'Favicon', 'ico, png · max 512KB'],
    ];
@endphp

@section('content')
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Site Settings</h3>
        <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
            <li><a href="{{ route('admin.dashboard') }}"><div class="text-tiny">Dashboard</div></a></li>
            <li><i class="icon-chevron-right"></i></li>
            <li><div class="text-tiny">Site Settings</div></li>
        </ul>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('admin.site.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="wg-box mb-20">
            <h5>Logo & Favicon</h5>
            <div class="ss-images">
                @foreach ($images as [$key, $label, $hint])
                    <div class="ss-image">
                        <div class="body-title mb-10">{{ $label }}</div>
                        <div class="ss-image__preview">
                            @if (! empty($s[$key]))
                                <img src="{{ asset('storage/' . $s[$key]) }}" alt="{{ $label }}">
                            @else
                                <span class="text-tiny">Default</span>
                            @endif
                        </div>
                        <input type="file" name="{{ $key }}" accept="{{ $key === 'favicon' ? '.ico,image/*' : 'image/*' }}">
                        <div class="text-tiny mt-5">{{ $hint }}</div>
                        @if (! empty($s[$key]))
                            <label class="text-tiny mt-5 d-block"><input type="checkbox" name="remove_{{ $key }}" value="1"> Remove</label>
                        @endif
                        @error($key)<div class="text-danger text-tiny">{{ $message }}</div>@enderror
                    </div>
                @endforeach
            </div>
        </div>

        @foreach ($groups as $title => $fields)
            <div class="wg-box mb-20">
                <h5>{{ $title }}</h5>
                <div class="ss-grid">
                    @foreach ($fields as [$key, $label, $type, $placeholder])
                        <fieldset class="{{ $type === 'textarea' || $key === 'map_embed_url' ? 'ss-wide' : '' }}">
                            <div class="body-title mb-10">{{ $label }}</div>
                            @if ($type === 'textarea')
                                <textarea name="{{ $key }}" rows="3" placeholder="{{ $placeholder }}">{{ $v($key) }}</textarea>
                            @else
                                <input type="{{ $type }}" name="{{ $key }}" value="{{ $v($key) }}" placeholder="{{ $placeholder }}">
                            @endif
                            @if ($key === 'map_embed_url')
                                <div class="text-tiny mt-5">Google Maps &gt; Share &gt; "Embed a map" &gt; HTML me se sirf <code>src="..."</code> wala link copy karein.</div>
                            @endif
                            @error($key)<div class="text-danger text-tiny">{{ $message }}</div>@enderror
                        </fieldset>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="ss-save">
            <button type="submit" class="tf-button style-1 w208">Save Settings</button>
        </div>
    </form>
@endsection

@push('styles')
    <style>
        .ss-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px; }
        .ss-grid .ss-wide { grid-column: 1 / -1; }
        .ss-grid textarea { width: 100%; }
        .ss-images { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px; }
        .ss-image__preview { height: 90px; border: 1px dashed #ccc; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 10px; background: #fafafa; }
        .ss-image__preview img { max-height: 80px; max-width: 90%; object-fit: contain; }
        .ss-save { position: sticky; bottom: 0; padding: 12px 0; background: inherit; z-index: 5; }
        .wg-box h5 { margin-bottom: 10px; }
        .alert { font-size: initial; }
    </style>
@endpush
