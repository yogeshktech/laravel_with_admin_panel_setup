{{-- Create aur Edit dono isi form ko use karte hain. $product create me khaali (new Product) hota hai. --}}
@php
    $selectedColors = old('colors', $product->exists ? $product->colors->pluck('id')->all() : []);
    $selectedSizes = old('sizes', $product->exists ? $product->sizes->pluck('id')->all() : []);
@endphp

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="tf-section-2 form-add-product">
    {{-- ================= LEFT: Basic info ================= --}}
    <div class="wg-box">
        <fieldset class="name">
            <div class="body-title mb-10">Product Name <span class="tf-color-1">*</span></div>
            <input class="mb-10" type="text" placeholder="Enter product name" name="name" id="name"
                value="{{ old('name', $product->name) }}" required>
        </fieldset>

        <div class="cols gap22">
            <fieldset class="name">
                <div class="body-title mb-10">Slug</div>
                <input class="mb-10" type="text" placeholder="Auto generate hoga" name="slug" id="slug"
                    value="{{ old('slug', $product->slug) }}">
            </fieldset>
            <fieldset class="name">
                <div class="body-title mb-10">Product Code</div>
                <input class="mb-10" type="text" placeholder="e.g. EIS156261" name="product_code"
                    value="{{ old('product_code', $product->product_code) }}">
            </fieldset>
        </div>

        <div class="cols gap22">
            <fieldset class="category">
                <div class="body-title mb-10">Category</div>
                <select name="category_id" class="selectpicker w-full" data-live-search="true">
                    <option value="">Choose category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ str_repeat('— ', $category->depth) }}{{ $category->categoryname }}
                        </option>
                    @endforeach
                </select>
            </fieldset>
            <fieldset class="brand">
                <div class="body-title mb-10">Brand</div>
                <select name="brand_id" class="selectpicker w-full" data-live-search="true">
                    <option value="">Choose brand</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}"
                            {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                            {{ $brand->brandname }}
                        </option>
                    @endforeach
                </select>
            </fieldset>
        </div>

        <div class="cols gap22">
            <fieldset>
                <div class="body-title mb-10">Colors</div>
                <select name="colors[]" class="selectpicker w-full" multiple data-live-search="true"
                    title="Choose colors" data-actions-box="true">
                    @foreach ($colors as $color)
                        <option value="{{ $color->id }}" {{ in_array($color->id, $selectedColors) ? 'selected' : '' }}>
                            {{ $color->colorname }}
                        </option>
                    @endforeach
                </select>
            </fieldset>
            <fieldset>
                <div class="body-title mb-10">Sizes</div>
                <select name="sizes[]" class="selectpicker w-full" multiple data-live-search="true"
                    title="Choose sizes" data-actions-box="true">
                    @foreach ($sizes as $size)
                        <option value="{{ $size->id }}" {{ in_array($size->id, $selectedSizes) ? 'selected' : '' }}>
                            {{ $size->sizename }}
                        </option>
                    @endforeach
                </select>
            </fieldset>
        </div>

        <div class="cols gap22">
            <fieldset class="name">
                <div class="body-title mb-10">Admin Type</div>
                <input class="mb-10" type="text" name="admin_type" value="{{ old('admin_type', $product->admin_type) }}">
            </fieldset>
            <fieldset class="name">
                <div class="body-title mb-10">Type</div>
                <input class="mb-10" type="text" name="type" value="{{ old('type', $product->type) }}">
            </fieldset>
        </div>

        <fieldset>
            <div class="body-title mb-10">Short Description</div>
            <textarea class="mb-10" name="short_description" rows="3">{{ old('short_description', $product->short_description) }}</textarea>
        </fieldset>

        <fieldset>
            <div class="body-title mb-10">Specification</div>
            <textarea class="mb-10" name="specification" rows="4">{{ old('specification', $product->specification) }}</textarea>
        </fieldset>

        <fieldset>
            <div class="body-title mb-10">Description</div>
            <textarea class="mb-10" name="description" rows="6">{{ old('description', $product->description) }}</textarea>
        </fieldset>

        <fieldset>
            <div class="body-title mb-10">Dropdown Options</div>
            <textarea class="mb-10" name="dropdown_options" rows="2">{{ old('dropdown_options', $product->dropdown_options) }}</textarea>
        </fieldset>
    </div>

    {{-- ================= RIGHT: Price, stock, media, SEO ================= --}}
    <div class="wg-box">
        <div class="cols gap22">
            <fieldset class="name">
                <div class="body-title mb-10">Base Price</div>
                <input type="number" step="0.01" min="0" name="base_price" value="{{ old('base_price', $product->base_price) }}">
            </fieldset>
            <fieldset class="name">
                <div class="body-title mb-10">MRP</div>
                <input type="number" step="0.01" min="0" name="mrp" value="{{ old('mrp', $product->mrp) }}">
            </fieldset>
        </div>
        <div class="cols gap22">
            <fieldset class="name">
                <div class="body-title mb-10">Sale Price</div>
                <input type="number" step="0.01" min="0" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}">
            </fieldset>
            <fieldset class="name">
                <div class="body-title mb-10">Discount % <span class="text-tiny">(khaali chhodo = auto)</span></div>
                <input type="number" step="0.01" min="0" max="100" name="discount_off_percentage"
                    value="{{ old('discount_off_percentage', $product->discount_off_percentage) }}">
            </fieldset>
        </div>

        <div class="cols gap22">
            <fieldset class="name">
                <div class="body-title mb-10">In Stock (Qty) <span class="tf-color-1">*</span></div>
                <input type="number" min="0" name="in_stock" value="{{ old('in_stock', $product->in_stock ?? 0) }}" required>
            </fieldset>
            <fieldset class="name">
                <div class="body-title mb-10">Min Order Qty <span class="tf-color-1">*</span></div>
                <input type="number" min="1" name="min_order_qty" value="{{ old('min_order_qty', $product->min_order_qty ?? 1) }}" required>
            </fieldset>
        </div>

        <div class="cols gap22">
            <fieldset class="name">
                <div class="body-title mb-10">Product Weight</div>
                <input type="text" name="product_weight" value="{{ old('product_weight', $product->product_weight) }}">
            </fieldset>
            <fieldset class="name">
                <div class="body-title mb-10">Tags <span class="text-tiny">(comma se alag)</span></div>
                <input type="text" name="tags" value="{{ old('tags', $product->tags) }}">
            </fieldset>
        </div>

        <div class="cols gap22">
            <fieldset class="name">
                <div class="body-title mb-10">Upsells <span class="text-tiny">(product codes)</span></div>
                <input type="text" name="upsells" value="{{ old('upsells', $product->upsells) }}">
            </fieldset>
            <fieldset class="name">
                <div class="body-title mb-10">Cross Sells <span class="text-tiny">(product codes)</span></div>
                <input type="text" name="cross_sells" value="{{ old('cross_sells', $product->cross_sells) }}">
            </fieldset>
        </div>

        <fieldset>
            <div class="body-title mb-10">Product Image</div>
            <div class="upload-image flex-grow mb-10">
                <div class="item" id="imgpreview" style="{{ $product->image_url ? '' : 'display:none' }}">
                    <img src="{{ $product->image_url }}" class="effect8" alt="">
                </div>
                <div id="upload-file" class="item up-load">
                    <label class="uploadfile" for="myFile">
                        <span class="icon"><i class="icon-upload-cloud"></i></span>
                        <span class="body-text">Image upload karo ya neeche URL do</span>
                        <input type="file" id="myFile" name="image_file" accept="image/*">
                    </label>
                </div>
            </div>
            <input type="text" name="product_image" placeholder="https://... (comma se ek se zyada)"
                value="{{ old('product_image', $product->product_image) }}">
        </fieldset>

        <fieldset class="name">
            <div class="body-title mb-10">Product Video URL</div>
            <input type="text" name="product_video" value="{{ old('product_video', $product->product_video) }}">
        </fieldset>
        <fieldset class="name">
            <div class="body-title mb-10">PDF Datasheet URL</div>
            <input type="text" name="pdf_datasheet_url" value="{{ old('pdf_datasheet_url', $product->pdf_datasheet_url) }}">
        </fieldset>

        <fieldset class="name">
            <div class="body-title mb-10">Meta Title</div>
            <input type="text" name="meta_title" value="{{ old('meta_title', $product->meta_title) }}">
        </fieldset>
        <fieldset class="name">
            <div class="body-title mb-10">Meta Keyword</div>
            <input type="text" name="meta_keyword" value="{{ old('meta_keyword', $product->meta_keyword) }}">
        </fieldset>
        <fieldset>
            <div class="body-title mb-10">Meta Description</div>
            <textarea name="meta_description" rows="2">{{ old('meta_description', $product->meta_description) }}</textarea>
        </fieldset>

        <div class="cols gap22">
            @foreach (['is_featured' => 'Featured', 'is_bestseller' => 'Bestseller'] as $field => $label)
                <fieldset>
                    <div class="body-title mb-10">{{ $label }}</div>
                    <div class="select">
                        <select name="{{ $field }}">
                            <option value="0" {{ old($field, (int) $product->$field) == 0 ? 'selected' : '' }}>No</option>
                            <option value="1" {{ old($field, (int) $product->$field) == 1 ? 'selected' : '' }}>Yes</option>
                        </select>
                    </div>
                </fieldset>
            @endforeach
            <fieldset>
                <div class="body-title mb-10">Status</div>
                <div class="select">
                    <select name="status">
                        <option value="1" {{ old('status', $product->exists ? (int) $product->status : 1) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status', $product->exists ? (int) $product->status : 1) == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </fieldset>
        </div>

        <div class="cols gap10">
            <button class="tf-button w-full" type="submit">{{ $product->exists ? 'Update product' : 'Add product' }}</button>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Naam likhte hi slug banao (sirf jab tak slug haath se edit na kiya ho)
            const name = document.getElementById('name');
            const slug = document.getElementById('slug');
            let slugTouched = slug.value !== '';
            slug.addEventListener('input', () => slugTouched = true);
            name.addEventListener('input', function() {
                if (slugTouched) return;
                slug.value = this.value.toLowerCase().trim()
                    .replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-');
            });

            // Image preview
            document.getElementById('myFile').addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    document.querySelector('#imgpreview img').src = URL.createObjectURL(this.files[0]);
                    document.getElementById('imgpreview').style.display = 'block';
                }
            });
        });
    </script>
@endpush
