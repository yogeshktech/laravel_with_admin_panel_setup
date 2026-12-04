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
                        <a href="{{ route('admin.brands') }}">
                            <div class="text-tiny">Brands</div>
                        </a>
                    </li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li>
                        <div class="text-tiny">Update Brand</div>
                    </li>
                </ul>
            </div>

            <div class="wg-box">

                <form class="form-new-product form-style-1" action="{{ route('admin.brand.update', $brand->brandslug) }}"
                    method="POST" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- Brand Name --}}
                    <fieldset class="name">
                        <div class="body-title">
                            Brand Name <span class="tf-color-1">*</span>
                        </div>

                        <input class="flex-grow" type="text" placeholder="Enter Brand Name" name="brandname"
                            id="brandname" value="{{ old('brandname', $brand->brandname) }}" required>
                    </fieldset>

                    @error('brandname')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Brand Slug --}}
                    <fieldset class="name">
                        <div class="body-title">
                            Brand Slug <span class="tf-color-1">*</span>
                        </div>

                        <input class="flex-grow" type="text" placeholder="Auto Generated Slug" name="brandslug"
                            id="brandslug" value="{{ old('brandslug', $brand->brandslug) }}" readonly required>
                    </fieldset>

                    @error('brandslug')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Brand Image --}}
                    <fieldset>
                        <div class="body-title">Upload Brand Image</div>

                        <div class="upload-image flex-grow">

                            {{-- Current Image Preview --}}
                            <div class="item" id="imgpreview"
                                style="{{ $brand->brandimage ? 'display:block' : 'display:none' }}">

                                <img src="{{ $brand->brandimage ? asset('storage/' . $brand->brandimage) : '' }}"
                                    class="effect8" alt="Brand Preview"
                                    style="width:100px; height:100px; object-fit:contain;">
                            </div>

                            <div id="upload-file" class="item up-load">
                                <label class="uploadfile" for="myFile">
                                    <span class="icon">
                                        <i class="icon-upload-cloud"></i>
                                    </span>

                                    <span class="body-text">
                                        Select a new image
                                        <span class="tf-color">click to browse</span>
                                    </span>

                                    <input type="file" id="myFile" name="brandimage" accept="image/*">
                                </label>
                            </div>
                        </div>
                    </fieldset>

                    @error('brandimage')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Status --}}
                    <fieldset>
                        <div class="body-title">Status</div>

                        <select name="status">
                            <option value="1" {{ old('status', $brand->status) == '1' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0" {{ old('status', $brand->status) == '0' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </fieldset>

                    {{-- Home Status --}}
                    <fieldset>
                        <div class="body-title">Home Status</div>

                        <select name="homestatus">
                            <option value="1" {{ old('homestatus', $brand->homestatus) == '1' ? 'selected' : '' }}>
                                Show on Home
                            </option>

                            <option value="0" {{ old('homestatus', $brand->homestatus) == '0' ? 'selected' : '' }}>
                                Hide from Home
                            </option>
                        </select>
                    </fieldset>

                    <div class="bot">
                        <div></div>
                        <button class="tf-button w208" type="submit">
                            Update Brand
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const brandName = document.getElementById('brandname');
            const brandSlug = document.getElementById('brandslug');

            // Generate slug when brand name changes
            brandName.addEventListener('input', function() {
                let slug = this.value
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');

                brandSlug.value = slug;
            });

            // Preview newly selected image
            const fileInput = document.getElementById('myFile');
            const preview = document.querySelector('#imgpreview img');
            const previewBox = document.getElementById('imgpreview');

            fileInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    preview.src = URL.createObjectURL(this.files[0]);
                    previewBox.style.display = 'block';
                }
            });

        });
    </script>
@endsection

@section('scripts')

@endsection
