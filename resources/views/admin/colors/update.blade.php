@extends('admin.layouts.layout')

@section('title', 'Update Brand')

@section('content')
    <div class="main-content-inner">
        <div class="main-content-wrap">

            <div class="flex items-center flex-wrap justify-between gap20 mb-27">
                <h3>Brand Information</h3>

                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                    <li>
                        <a href="{{ route('admin.dashboard') }}">
                            <div class="text-tiny">Dashboard</div>
                        </a>
                    </li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li>
                        <a href="{{ route('admin.colors') }}">
                            <div class="text-tiny">Colors</div>
                        </a>
                    </li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li>
                        <div class="text-tiny">Update Color</div>
                    </li>
                </ul>
            </div>

            <div class="wg-box">

                <form class="form-new-product form-style-1" action="{{ route('admin.color.update', $color->colorslug) }}"
                    method="POST" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- Color Name --}}
                    <fieldset class="name">
                        <div class="body-title">
                            Color Name <span class="tf-color-1">*</span>
                        </div>

                        <input class="flex-grow" type="text" placeholder="Enter Color Name" name="colorname"
                            id="colorname" value="{{ old('colorname', $color->colorname) }}" required>
                    </fieldset>

                    @error('colorname')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Color Slug --}}
                    <fieldset class="name">
                        <div class="body-title">
                            Color Slug <span class="tf-color-1">*</span>
                        </div>

                        <input class="flex-grow" type="text" placeholder="Auto Generated Slug" name="colorslug"
                            id="colorslug" value="{{ old('colorslug', $color->colorslug) }}" readonly required>
                    </fieldset>

                    @error('colorslug')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Status --}}
                    <fieldset>
                        <div class="body-title">Status</div>

                        <select name="status">
                            <option value="1" {{ old('status', $color->status) == '1' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0" {{ old('status', $color->status) == '0' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </fieldset>

                    <div class="bot">
                        <div></div>
                        <button class="tf-button w208" type="submit">
                            Update Color
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

        const colorName = document.getElementById('colorname');
        const colorSlug = document.getElementById('colorslug');

        colorName.addEventListener('input', function() {

            let slug = this.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');

            colorSlug.value = slug;
        });

    });
    </script>
@endsection

@section('scripts')

@endsection
