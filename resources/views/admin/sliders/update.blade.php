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
                        <div class="text-tiny">Update Slide</div>
                    </li>
                </ul>
            </div>
            <!-- new-category -->
            <div class="wg-box">

                <form class="form-new-product form-style-1" action="{{ route('admin.slider.update', $slide->slideslug) }}"
                    method="POST" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- Title --}}
                    <fieldset class="name">
                        <div class="body-title">Title *</div>
                        <input type="text" name="title" id="title" value="{{ old('title', $slide->title) }}"
                            required>
                    </fieldset>
                    @error('title')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Slug --}}
                    <fieldset class="name">
                        <div class="body-title">Slider Slug *</div>
                        <input type="text" name="slideslug" id="slideslug"
                            value="{{ old('slideslug', $slide->slideslug) }}" readonly required>
                    </fieldset>
                    @error('slideslug')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Tagline --}}
                    <fieldset class="name">
                        <div class="body-title">Tagline *</div>
                        <input type="text" name="tagline" value="{{ old('tagline', $slide->tagline) }}" required>
                    </fieldset>
                    @error('tagline')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Subtitle --}}
                    <fieldset class="name">
                        <div class="body-title">Subtitle *</div>
                        <input type="text" name="subtitle" value="{{ old('subtitle', $slide->subtitle) }}" required>
                    </fieldset>
                    @error('subtitle')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Link --}}
                    <fieldset class="name">
                        <div class="body-title">Link</div>
                        <input type="text" name="link" value="{{ old('link', $slide->link) }}">
                    </fieldset>
                    @error('link')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Slider Image --}}
                    <fieldset>
                        <div class="body-title">Upload Brand Image</div>

                        <div class="upload-image flex-grow">

                            {{-- Current Image Preview --}}
                            <div class="item" id="imgpreview"
                                style="{{ $slide->slideimage ? 'display:block' : 'display:none' }}">

                                <img src="{{ $slide->slideimage ? asset('storage/' . $slide->slideimage) : '' }}"
                                    class="effect8" alt="Brand Preview"
                                    style="width:100%; height:100px; object-fit:contain;">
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

                                    <input type="file" id="myFile" name="slideimage" accept="image/*">
                                </label>
                            </div>
                        </div>
                    </fieldset>

                    @error('slideimage')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                    



                    {{-- Status --}}
                    <fieldset>
                        <div class="body-title">Status</div>
                        <select name="status">
                            <option value="1" {{ old('status', $slide->status) == '1' ? 'selected' : '' }}>Active
                            </option>
                            <option value="0" {{ old('status', $slide->status) == '0' ? 'selected' : '' }}>Inactive
                            </option>
                        </select>
                    </fieldset>

                    <div class="bot">
                        <div></div>
                        <button class="tf-button w208" type="submit">Update Slider</button>
                    </div>

                </form>

            </div>
            <!-- /new-category -->
        </div>
        <!-- /main-content-wrap -->
    </div>
    <script>
            document.addEventListener('DOMContentLoaded', function() {

                const title = document.getElementById('title');
                const slug = document.getElementById('slideslug');

                title.addEventListener('input', function() {

                    slug.value = this.value
                        .toLowerCase()
                        .trim()
                        .replace(/[^a-z0-9\s-]/g, '')
                        .replace(/\s+/g, '-')
                        .replace(/-+/g, '-');

                });

                // Preview selected image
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
