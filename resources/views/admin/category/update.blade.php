@extends('admin.layouts.layout')

@section('title', 'Edit Category')

@section('content')
    <div class="main-content-inner">
        <div class="main-content-wrap">
            <div class="flex items-center flex-wrap justify-between gap20 mb-27">
                <h3>Edit Category</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                    <li>
                        <a href="{{ route('admin.dashboard') }}">
                            <div class="text-tiny">Dashboard</div>
                        </a>
                    </li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li>
                        <a href="{{ route('admin.category') }}">
                            <div class="text-tiny">Categories</div>
                        </a>
                    </li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li>
                        <div class="text-tiny">Edit Category</div>
                    </li>
                </ul>
            </div>

            <div class="wg-box">
                <form class="form-new-product form-style-1"
                    action="{{ route('admin.category.update', $category->categoryslug) }}" method="POST"
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- Parent Category --}}
                    <fieldset class="category">
                        <div class="body-title">Parent Category</div>
                        <div class="select flex-grow">
                            <select name="parent_id">
                                <option value="">-- None (Main Category) --</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ old('parent_id', $category->parent_id) == $cat->id ? 'selected' : '' }}>
                                        {{ str_repeat('— ', $cat->depth) }}{{ $cat->categoryname }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </fieldset>
                    @error('parent_id')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Category Name --}}
                    <fieldset class="name">
                        <div class="body-title">Category Name <span class="tf-color-1">*</span></div>
                        <input class="flex-grow" type="text" placeholder="Category name" name="categoryname"
                            id="categoryname" value="{{ old('categoryname', $category->categoryname) }}" required>
                    </fieldset>
                    @error('categoryname')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Category Slug --}}
                    <fieldset class="name">
                        <div class="body-title">Category Slug <span class="tf-color-1">*</span></div>
                        <input class="flex-grow" type="text" placeholder="Auto Generated Slug" name="categoryslug"
                            id="categoryslug" value="{{ old('categoryslug', $category->categoryslug) }}" readonly
                            required>
                    </fieldset>
                    @error('categoryslug')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Category Image --}}
                    <fieldset>
                        <div class="body-title">Upload Image</div>
                        <div class="upload-image flex-grow">
                            <div class="item" id="imgpreview"
                                style="{{ $category->categoryimage ? 'display:block' : 'display:none' }}">
                                <img src="{{ $category->categoryimage ? asset('storage/' . $category->categoryimage) : '' }}"
                                    class="effect8" alt="Category Preview"
                                    style="width:100px; height:100px; object-fit:contain;">
                            </div>
                            <div id="upload-file" class="item up-load">
                                <label class="uploadfile" for="myFile">
                                    <span class="icon">
                                        <i class="icon-upload-cloud"></i>
                                    </span>
                                    <span class="body-text">Select a new image
                                        <span class="tf-color">click to browse</span>
                                    </span>
                                    <input type="file" id="myFile" name="categoryimage" accept="image/*">
                                </label>
                            </div>
                        </div>
                    </fieldset>
                    @error('categoryimage')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Status --}}
                    <fieldset>
                        <div class="body-title">Status</div>
                        <select name="status">
                            <option value="1" {{ old('status', $category->status) == '1' ? 'selected' : '' }}>Active
                            </option>
                            <option value="0" {{ old('status', $category->status) == '0' ? 'selected' : '' }}>Inactive
                            </option>
                        </select>
                    </fieldset>

                    <div class="bot">
                        <div></div>
                        <button class="tf-button w208" type="submit">Update Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // Slug auto generate
            const nameInput = document.getElementById('categoryname');
            const slugInput = document.getElementById('categoryslug');

            nameInput.addEventListener('input', function() {
                slugInput.value = this.value
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
            });

            // Image preview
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
