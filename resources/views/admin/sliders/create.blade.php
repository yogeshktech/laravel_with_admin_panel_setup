@extends('admin.layouts.layout')

@section('title', 'Dashboard')

@section('content')
    <div class="main-content-inner">
        <!-- main-content-wrap -->
        <div class="main-content-wrap">
            <div class="flex items-center flex-wrap justify-between gap20 mb-27">
                <h3>Slide</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                    <li>
                        <a href="{{ route('admin.dashboard') }}">
                            <div class="text-tiny">Dashboard</div>
                        </a>
                    </li>
                    <li>
                        <i class="icon-chevron-right"></i>
                    </li>
                    <li>
                        <a href="{{ route('admin.slider') }}">
                            <div class="text-tiny">Slider</div>
                        </a>
                    </li>
                    <li>
                        <i class="icon-chevron-right"></i>
                    </li>
                    <li>
                        <div class="text-tiny">New Slide</div>
                    </li>
                </ul>
            </div>
            <!-- new-category -->
            <div class="wg-box">

                <form class="form-new-product form-style-1" action="{{ route('admin.slider.store') }}" method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    {{-- Title --}}
                    <fieldset class="name">
                        <div class="body-title">Title <span class="tf-color-1">*</span></div>
                        <input class="flex-grow" type="text" name="title" placeholder="Enter Title"
                            value="{{ old('title') }}" required>
                    </fieldset>
                    @error('title')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                    {{-- Slug --}}
                    <fieldset class="name">
                        <div class="body-title">Slug <span class="tf-color-1">*</span></div>

                        <input class="flex-grow" type="text" id="slideslug" name="slideslug" placeholder="Enter Slug"
                            value="{{ old('slideslug') }}" required readonly>
                    </fieldset>

                    @error('slideslug')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                    {{-- Tagline --}}
                    <fieldset class="name">
                        <div class="body-title">Tagline <span class="tf-color-1">*</span></div>
                        <input class="flex-grow" type="text" name="tagline" placeholder="Enter Tagline"
                            value="{{ old('tagline') }}" required>
                    </fieldset>
                    @error('tagline')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Subtitle --}}
                    <fieldset class="name">
                        <div class="body-title">Subtitle <span class="tf-color-1">*</span></div>
                        <input class="flex-grow" type="text" name="subtitle" placeholder="Enter Subtitle"
                            value="{{ old('subtitle') }}" required>
                    </fieldset>
                    @error('subtitle')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Link --}}
                    <fieldset class="name">
                        <div class="body-title">Link</div>
                        <input class="flex-grow" type="text" name="link" placeholder="Enter Link"
                            value="{{ old('link') }}">
                    </fieldset>
                    @error('link')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Image --}}
                    <fieldset>
                        <div class="body-title">Upload Image <span class="tf-color-1">*</span></div>
                        <div class="upload-image flex-grow">
                            <div class="item" id="imgpreview" style="display:none">
                                <img src="" class="effect8" alt="Slide Preview"
                                    style="width:100%; height:100px; object-fit:contain;">
                            </div>
                            <div class="item up-load">
                                <label class="uploadfile" for="slideimage">
                                    <span class="icon">
                                        <i class="icon-upload-cloud"></i>
                                    </span>
                                    <span class="body-text">
                                        Drop your image here or select
                                        <span class="tf-color">click to browse</span>
                                    </span>
                                    <input type="file" id="slideimage" name="slideimage" accept="image/*" required>
                                </label>
                            </div>
                        </div>                    </fieldset>
                    @error('slideimage')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Status --}}
                    <fieldset>
                        <div class="body-title">Status</div>
                        <select name="status">
                            <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </fieldset>
                    @error('status')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    <div class="bot">
                        <div></div>
                        <button class="tf-button w208" type="submit">Save Slider</button>
                    </div>

                </form>

            </div>
            <!-- /new-category -->
        </div>
        <!-- /main-content-wrap -->
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const title = document.querySelector('input[name="title"]');
            const slug = document.getElementById('slideslug');
            const imageInput = document.getElementById('slideimage');
            const preview = document.querySelector('#imgpreview img');
            const previewBox = document.getElementById('imgpreview');

            function generateSlug(value) {
                return value
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
            }

            // Generate slug on page load
            if (title.value) {
                slug.value = generateSlug(title.value);
            }

            // Generate slug while typing
            title.addEventListener('input', function() {
                slug.value = generateSlug(this.value);
            });

            // Image preview
            imageInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    preview.src = URL.createObjectURL(this.files[0]);
                    previewBox.style.display = 'block';
                }
            });

        });
    </script>
@endsection
