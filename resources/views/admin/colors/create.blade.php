@extends('admin.layouts.layout')

@section('title', 'Add Color')

@section('content')
    <div class="main-content-inner">
        <div class="main-content-wrap">

            <div class="flex items-center flex-wrap justify-between gap20 mb-27">
                <h3>Color Information</h3>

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
                        <div class="text-tiny">New Color</div>
                    </li>
                </ul>
            </div>

            <div class="wg-box">

                <form class="form-new-product form-style-1" action="{{ route('admin.colors.store') }}" method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    {{-- Brand Name --}}
                    <fieldset class="name">
                        <div class="body-title">
                            Color Name <span class="tf-color-1">*</span>
                        </div>

                        <input class="flex-grow" type="text" placeholder="Enter Color Name" name="colorname"
                            id="colorname" value="{{ old('colorname') }}" required>
                    </fieldset>
                    @error('colorname')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                    {{-- Brand Slug --}}
                    <fieldset class="name">
                        <div class="body-title">
                            Color Slug <span class="tf-color-1">*</span>
                        </div>

                        <input class="flex-grow" type="text" placeholder="Auto Generated Slug" name="colorslug"
                            id="colorslug" value="{{ old('colorslug') }}" readonly required><br>
                        @error('colorslug')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </fieldset>
                    {{-- Status --}}
                    <fieldset>
                        <div class="body-title">Status</div>

                        <select name="status">
                            <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </fieldset>
                    
                    <div class="bot">
                        <div></div>
                        <button class="tf-button w208" type="submit">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

     <script>
        document.addEventListener('DOMContentLoaded', function() {

            const colorname = document.getElementById('colorname');
            const colorSlug = document.getElementById('colorslug');

            colorname.addEventListener('input', function() {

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
