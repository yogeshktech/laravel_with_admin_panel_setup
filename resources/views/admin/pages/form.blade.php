@extends('admin.layouts.layout')

@section('title', $page->exists ? 'Edit Page' : 'Add Page')

@section('content')
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>{{ $page->exists ? 'Edit: ' . $page->title : 'Add Page' }}</h3>
        <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
            <li><a href="{{ route('admin.dashboard') }}"><div class="text-tiny">Dashboard</div></a></li>
            <li><i class="icon-chevron-right"></i></li>
            <li><a href="{{ route('admin.pages') }}"><div class="text-tiny">Pages</div></a></li>
            <li><i class="icon-chevron-right"></i></li>
            <li><div class="text-tiny">{{ $page->exists ? 'Edit' : 'Add' }}</div></li>
        </ul>
    </div>

    <form action="{{ $page->exists ? route('admin.pages.update', $page->id) : route('admin.pages.store') }}" method="POST"
        enctype="multipart/form-data" class="wg-box form-style-1">
        @csrf
        @if ($page->exists) @method('PUT') @endif

        <fieldset class="name">
            <div class="body-title">Title <span class="tf-color-1">*</span></div>
            <input class="flex-grow" type="text" name="title" value="{{ old('title', $page->title) }}" required>
        </fieldset>
        @error('title')<span class="text-danger">{{ $message }}</span>@enderror

        <fieldset class="name">
            <div class="body-title">Slug (URL)</div>
            <input class="flex-grow" type="text" name="slug" value="{{ old('slug', $page->slug) }}"
                placeholder="khaali chhodein to title se ban jayega" {{ $page->is_core ? 'readonly' : '' }}>
        </fieldset>
        @error('slug')<span class="text-danger">{{ $message }}</span>@enderror

        <fieldset>
            <div class="body-title">Content</div>
            <div class="flex-grow">
                <textarea name="content" id="page-content" rows="15">{{ old('content', $page->content) }}</textarea>
            </div>
        </fieldset>
        @error('content')<span class="text-danger">{{ $message }}</span>@enderror

        <fieldset>
            <div class="body-title">Banner Image (optional)</div>
            <div class="flex-grow">
                @if ($page->image)
                    <img src="{{ asset('storage/' . $page->image) }}" alt="" style="max-height:120px" class="mb-10 d-block">
                    <label class="text-tiny"><input type="checkbox" name="remove_image" value="1"> Remove image</label>
                @endif
                <input type="file" name="image" accept="image/*">
            </div>
        </fieldset>
        @error('image')<span class="text-danger">{{ $message }}</span>@enderror

        <fieldset class="name">
            <div class="body-title">Meta Title</div>
            <input class="flex-grow" type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}">
        </fieldset>
        <fieldset class="name">
            <div class="body-title">Meta Description</div>
            <textarea class="flex-grow" name="meta_description" rows="2">{{ old('meta_description', $page->meta_description) }}</textarea>
        </fieldset>

        <fieldset>
            <div class="body-title">Options</div>
            <div class="flex-grow flex gap20">
                <label><input type="checkbox" name="status" value="1" {{ old('status', $page->status) ? 'checked' : '' }}> Active</label>
                <label><input type="checkbox" name="show_in_footer" value="1" {{ old('show_in_footer', $page->show_in_footer) ? 'checked' : '' }}> Show in footer</label>
            </div>
        </fieldset>

        <div class="bot">
            <div></div>
            <button class="tf-button w208" type="submit">Save</button>
        </div>
    </form>
@endsection

@push('styles')
    <style>
        .ck-editor__editable { min-height: 350px; font-size: 14px; }
        .ck-content h2, .ck-content h3, .ck-content h4 { margin: 12px 0 8px; }
    </style>
@endpush

@push('scripts')
    {{-- Rich text editor (CKEditor 5, CDN) --}}
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
    <script>
        ClassicEditor.create(document.getElementById('page-content'), {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', '|', 'undo', 'redo']
        }).catch(console.error);
    </script>
@endpush
