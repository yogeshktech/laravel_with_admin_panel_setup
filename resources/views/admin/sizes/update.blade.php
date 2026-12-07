@extends('admin.layouts.layout')

@section('title', 'Update Size')

@section('content')
    <div class="main-content-inner">
        <div class="main-content-wrap">

            <div class="flex items-center flex-wrap justify-between gap20 mb-27">
                <h3>Size Information</h3>

                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                    <li>
                        <a href="{{ route('admin.dashboard') }}">
                            <div class="text-tiny">Dashboard</div>
                        </a>
                    </li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li>
                        <a href="{{ route('admin.sizes') }}">
                            <div class="text-tiny">Sizes</div>
                        </a>
                    </li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li>
                        <div class="text-tiny">Update Size</div>
                    </li>
                </ul>
            </div>

            <div class="wg-box">

                <form class="form-new-product form-style-1" action="{{ route('admin.size.update', $size->sizeslug) }}"
                    method="POST" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- Size Name --}}
                    <fieldset class="name">
                        <div class="body-title">
                            Size Name <span class="tf-size-1">*</span>
                        </div>

                        <input class="flex-grow" type="text" placeholder="Enter Size Name" name="sizename"
                            id="sizename" value="{{ old('sizename', $size->sizename) }}" required>
                    </fieldset>

                    @error('sizename')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Size Slug --}}
                    <fieldset class="name">
                        <div class="body-title">
                            Size Slug <span class="tf-size-1">*</span>
                        </div>

                        <input class="flex-grow" type="text" placeholder="Auto Generated Slug" name="sizeslug"
                            id="sizeslug" value="{{ old('sizeslug', $size->sizeslug) }}" readonly required>
                    </fieldset>

                    @error('sizeslug')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Status --}}
                    <fieldset>
                        <div class="body-title">Status</div>

                        <select name="status">
                            <option value="1" {{ old('status', $size->status) == '1' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0" {{ old('status', $size->status) == '0' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </fieldset>

                    <div class="bot">
                        <div></div>
                        <button class="tf-button w208" type="submit">
                            Update Size
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

    const sizeName = document.getElementById('sizename');
    const sizeSlug = document.getElementById('sizeslug');

    sizeName.addEventListener('input', function() {

        let slug = this.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');

        sizeSlug.value = slug;
    });

});
    </script>
@endsection

@section('scripts')

@endsection
