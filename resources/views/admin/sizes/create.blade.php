@extends('admin.layouts.layout')

@section('title', 'Add Size')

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
                        <div class="text-tiny">New Sizes</div>
                    </li>
                </ul>
            </div>

            <div class="wg-box">

                <form class="form-new-product form-style-1" action="{{ route('admin.sizes.store') }}" method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    {{-- size Name --}}
                    <fieldset class="name">
                        <div class="body-title">
                            Size Name <span class="tf-color-1">*</span>
                        </div>

                        <input class="flex-grow" type="text" placeholder="Enter Size Name" name="sizename"
                            id="sizename" value="{{ old('sizename') }}" required>
                    </fieldset>
                    @error('sizename')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                    {{-- size Slug --}}
                    <fieldset class="name">
                        <div class="body-title">
                            Size Slug <span class="tf-color-1">*</span>
                        </div>

                        <input class="flex-grow" type="text" placeholder="Auto Generated Slug" name="sizeslug"
                            id="sizeslug" value="{{ old('sizeslug') }}" readonly required><br>
                        @error('sizeslug')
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

            const sizename = document.getElementById('sizename');
            const sizeSlug = document.getElementById('sizeslug');

            sizename.addEventListener('input', function() {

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
