@extends('admin.layouts.layout')

@section('title', 'Products')

@section('content')
    @php
        // Multi-select filters me selected values
        $sel = fn ($key) => array_map('strval', (array) ($filters[$key] ?? []));
        $val = fn ($key) => $filters[$key] ?? '';
    @endphp

    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>All Products <span class="text-tiny">({{ $products->total() }})</span></h3>
        <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
            <li><a href="{{ route('admin.dashboard') }}"><div class="text-tiny">Dashboard</div></a></li>
            <li><i class="icon-chevron-right"></i></li>
            <li><div class="text-tiny">All Products</div></li>
        </ul>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    {{-- ================= Import / Export ================= --}}
    <div class="wg-box mb-20">
        <div class="flex items-center justify-between gap10 flex-wrap">
            <form action="{{ route('admin.products.import') }}" method="POST" enctype="multipart/form-data"
                class="flex items-center gap10 flex-wrap">
                @csrf
                <input type="file" name="file" accept=".xlsx,.csv" required style="width:auto">
                <button type="submit" class="tf-button style-1">
                    <i class="icon-upload-cloud"></i>Import
                </button>
                <a href="{{ route('admin.products.sample') }}" class="text-tiny tf-color">Sample file download</a>
            </form>

            <div class="flex items-center gap10 flex-wrap">
                {{-- Export me wahi filters jaate hain jo abhi lage hain --}}
                <a class="tf-button style-2" href="{{ route('admin.products.export', request()->query()) }}">
                    <i class="icon-download"></i>Export Excel
                </a>
                <a class="tf-button style-2" href="{{ route('admin.products.export', array_merge(request()->query(), ['format' => 'csv'])) }}">
                    <i class="icon-download"></i>Export CSV
                </a>
                <a class="tf-button style-1" href="{{ route('admin.addproducts') }}">
                    <i class="icon-plus"></i>Add new
                </a>
            </div>
        </div>
    </div>

    {{-- ================= Import progress ================= --}}
    @if ($lastImport)
        <div class="wg-box mb-20" id="import-box"
            data-url="{{ route('admin.products.import.status', $lastImport->id) }}"
            data-running="{{ $lastImport->isRunning() ? 1 : 0 }}">
            <div class="flex items-center justify-between gap10 flex-wrap">
                <div class="body-title">
                    Import: <span>{{ $lastImport->file_name }}</span>
                    &nbsp;<span id="imp-status" class="badge bg-secondary">{{ $lastImport->status }}</span>
                </div>
                <div class="text-tiny" id="imp-numbers"></div>
            </div>

            <div class="progress mt-10" style="height: 22px;">
                <div id="imp-bar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                    style="width: {{ $lastImport->percent }}%; font-size: 13px;">{{ $lastImport->percent }}%</div>
            </div>

            <div class="text-tiny mt-10" id="imp-counts"></div>
            <div class="alert alert-warning mt-10 mb-0" id="imp-worker-hint" style="display:none">
                Import abhi tak shuru nahi hua. Kya queue worker chal raha hai? Terminal me chalao:
                <code>php artisan queue:work --timeout=0</code>
            </div>
            <div class="alert alert-danger mt-10 mb-0" id="imp-message" style="display:none"></div>
            <div class="alert alert-warning mt-10 mb-0" id="imp-errors" style="display:none">
                <strong>Ye rows import nahi hui:</strong>
                <ul class="mb-0 mt-2"></ul>
            </div>
            <div class="mt-10" id="imp-reload" style="display:none">
                <a href="{{ request()->fullUrl() }}" class="tf-button style-1 w208">Products list refresh karo</a>
            </div>
        </div>
    @endif

    {{-- ================= Filters ================= --}}
    <div class="wg-box mb-20">
        <form method="GET" action="{{ route('admin.products') }}" class="product-filters">
            <div class="filter-grid">
                <fieldset>
                    <div class="body-title mb-10">Search</div>
                    <input type="text" name="search" placeholder="Name, code, tag..." value="{{ $val('search') }}">
                </fieldset>

                <fieldset>
                    <div class="body-title mb-10">Category</div>
                    <select name="category[]" class="selectpicker w-full" multiple data-live-search="true"
                        title="All categories" data-actions-box="true" data-selected-text-format="count > 2">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ in_array((string) $category->id, $sel('category')) ? 'selected' : '' }}>
                                {{ str_repeat('— ', $category->depth) }}{{ $category->categoryname }}
                            </option>
                        @endforeach
                    </select>
                </fieldset>

                <fieldset>
                    <div class="body-title mb-10">Brand</div>
                    <select name="brand[]" class="selectpicker w-full" multiple data-live-search="true"
                        title="All brands" data-actions-box="true" data-selected-text-format="count > 2">
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}" {{ in_array((string) $brand->id, $sel('brand')) ? 'selected' : '' }}>
                                {{ $brand->brandname }}
                            </option>
                        @endforeach
                    </select>
                </fieldset>

                <fieldset>
                    <div class="body-title mb-10">Color</div>
                    <select name="color[]" class="selectpicker w-full" multiple data-live-search="true"
                        title="All colors" data-actions-box="true" data-selected-text-format="count > 2">
                        @foreach ($colors as $color)
                            <option value="{{ $color->id }}" {{ in_array((string) $color->id, $sel('color')) ? 'selected' : '' }}>
                                {{ $color->colorname }}
                            </option>
                        @endforeach
                    </select>
                </fieldset>

                <fieldset>
                    <div class="body-title mb-10">Size</div>
                    <select name="size[]" class="selectpicker w-full" multiple data-live-search="true"
                        title="All sizes" data-actions-box="true" data-selected-text-format="count > 2">
                        @foreach ($sizes as $size)
                            <option value="{{ $size->id }}" {{ in_array((string) $size->id, $sel('size')) ? 'selected' : '' }}>
                                {{ $size->sizename }}
                            </option>
                        @endforeach
                    </select>
                </fieldset>

                <fieldset>
                    <div class="body-title mb-10">Stock</div>
                    <div class="select">
                        <select name="stock">
                            <option value="">All</option>
                            <option value="in" {{ $val('stock') === 'in' ? 'selected' : '' }}>In stock</option>
                            <option value="out" {{ $val('stock') === 'out' ? 'selected' : '' }}>Out of stock</option>
                        </select>
                    </div>
                </fieldset>

                @foreach (['status' => ['Status', 'Active', 'Inactive'], 'featured' => ['Featured', 'Yes', 'No'], 'bestseller' => ['Bestseller', 'Yes', 'No']] as $key => [$label, $yes, $no])
                    <fieldset>
                        <div class="body-title mb-10">{{ $label }}</div>
                        <div class="select">
                            <select name="{{ $key }}">
                                <option value="">All</option>
                                <option value="1" {{ $val($key) === '1' ? 'selected' : '' }}>{{ $yes }}</option>
                                <option value="0" {{ $val($key) === '0' ? 'selected' : '' }}>{{ $no }}</option>
                            </select>
                        </div>
                    </fieldset>
                @endforeach

                <fieldset>
                    <div class="body-title mb-10">Sale Price</div>
                    <div class="flex gap10">
                        <input type="number" step="0.01" min="0" name="min_price" placeholder="Min" value="{{ $val('min_price') }}">
                        <input type="number" step="0.01" min="0" name="max_price" placeholder="Max" value="{{ $val('max_price') }}">
                    </div>
                </fieldset>

                <fieldset>
                    <div class="body-title mb-10">Sort by</div>
                    <div class="select">
                        <select name="sort">
                            @foreach (['latest' => 'Latest', 'oldest' => 'Oldest', 'name' => 'Name A-Z', 'price_low' => 'Price: Low to High', 'price_high' => 'Price: High to Low', 'stock' => 'Stock: Low first'] as $key => $label)
                                <option value="{{ $key }}" {{ $val('sort') === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </fieldset>

                <fieldset>
                    <div class="body-title mb-10">Per page</div>
                    <div class="select">
                        <select name="per_page">
                            @foreach ([10, 25, 50, 100] as $n)
                                <option value="{{ $n }}" {{ request('per_page') == $n ? 'selected' : '' }}>{{ $n }}</option>
                            @endforeach
                        </select>
                    </div>
                </fieldset>
            </div>

            <div class="flex items-center gap10 mt-20">
                <button type="submit" class="tf-button style-1"><i class="icon-filter"></i>Apply Filters</button>
                <a href="{{ route('admin.products') }}" class="tf-button style-2">Reset</a>
            </div>
        </form>
    </div>

    {{-- ================= Table ================= --}}
    <div class="wg-box">
        {{-- Bulk delete form alag rakha hai; checkboxes form="bulk-form" se isse jude hain
             (HTML me form ke andar form nahi aa sakta, har row ka delete bhi ek form hai) --}}
        <form id="bulk-form" action="{{ route('admin.products.bulkdelete') }}" method="POST"
            onsubmit="return confirm('Selected products delete karne hain?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="tf-button style-2" id="bulk-delete-btn" disabled>
                <i class="icon-trash-2"></i>Delete selected
            </button>
        </form>

        <div class="wg-table table-all-user">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="check-all"></th>
                            <th>Name</th>
                            <th>Code</th>
                            <th>Category</th>
                            <th>Brand</th>
                            <th>Color / Size</th>
                            <th>MRP</th>
                            <th>Sale Price</th>
                            <th>Stock</th>
                            <th>Flags</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td><input type="checkbox" name="ids[]" value="{{ $product->id }}" form="bulk-form" class="row-check"></td>
                                <td class="pname">
                                    @if ($product->image_url)
                                        <div class="image">
                                            <img src="{{ $product->image_url }}" alt="" style="object-fit:contain" loading="lazy">
                                        </div>
                                    @endif
                                    <div class="name">
                                        <a href="{{ route('admin.product.edit', $product->slug) }}" class="body-title-2">
                                            {{ \Illuminate\Support\Str::limit($product->name, 60) }}
                                        </a>
                                    </div>
                                </td>
                                <td>{{ $product->product_code }}</td>
                                <td>{{ $product->category?->categoryname }}</td>
                                <td>{{ $product->brand?->brandname }}</td>
                                <td>
                                    {{ $product->colors->pluck('colorname')->implode(', ') }}
                                    @if ($product->colors->isNotEmpty() && $product->sizes->isNotEmpty()) / @endif
                                    {{ $product->sizes->pluck('sizename')->implode(', ') }}
                                </td>
                                <td>{{ $product->mrp }}</td>
                                <td>
                                    {{ $product->sale_price }}
                                    @if ($product->discount_off_percentage > 0)
                                        <div class="text-tiny text-success">-{{ (float) $product->discount_off_percentage }}%</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="{{ $product->in_stock > 0 ? 'text-success' : 'text-danger' }}">{{ $product->in_stock }}</span>
                                </td>
                                <td class="text-tiny">
                                    @if ($product->is_featured) <span class="badge bg-primary">Featured</span> @endif
                                    @if ($product->is_bestseller) <span class="badge bg-warning text-dark">Bestseller</span> @endif
                                </td>
                                <td>{{ $product->status ? 'Active' : 'Inactive' }}</td>
                                <td>
                                    <div class="list-icon-function">
                                        <a href="{{ route('admin.product.edit', $product->slug) }}">
                                            <div class="item edit"><i class="icon-edit-3"></i></div>
                                        </a>
                                        <form action="{{ route('admin.product.delete', $product->slug) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this product?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="item text-danger delete"><i class="icon-trash-2"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center">Koi product nahi mila.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="divider"></div>
            <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .product-filters .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 16px;
        }
        .product-filters .bootstrap-select .dropdown-toggle { height: 50px; }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ---------- Import progress (har 2 sec me status poochho) ----------
            const box = document.getElementById('import-box');
            if (box) {
                const $ = id => document.getElementById(id);
                const labels = {
                    pending: 'Queue me hai', counting: 'Rows gin rahe hain...', processing: 'Import ho raha hai',
                    completed: 'Complete', failed: 'Failed'
                };
                const colors = {
                    pending: 'bg-secondary', counting: 'bg-info', processing: 'bg-primary',
                    completed: 'bg-success', failed: 'bg-danger'
                };
                let pendingSince = null;

                const render = d => {
                    $('imp-status').textContent = labels[d.status] || d.status;
                    $('imp-status').className = 'badge ' + (colors[d.status] || 'bg-secondary');

                    const bar = $('imp-bar');
                    bar.style.width = d.percent + '%';
                    bar.textContent = d.percent + '%';
                    bar.classList.toggle('progress-bar-animated', d.running);
                    bar.classList.toggle('bg-success', d.status === 'completed');
                    bar.classList.toggle('bg-danger', d.status === 'failed');

                    $('imp-numbers').textContent = d.total_rows
                        ? `${d.processed_rows.toLocaleString()} / ${d.total_rows.toLocaleString()} rows · ${d.elapsed}s`
                        : (d.elapsed ? d.elapsed + 's' : '');
                    $('imp-counts').textContent =
                        `New: ${d.created_count}  ·  Updated: ${d.updated_count}  ·  Failed: ${d.failed_count}`;

                    // 15 sec se zyada "pending" => worker nahi chal raha hoga
                    if (d.status === 'pending') {
                        pendingSince = pendingSince || Date.now();
                        $('imp-worker-hint').style.display = Date.now() - pendingSince > 15000 ? '' : 'none';
                    } else {
                        $('imp-worker-hint').style.display = 'none';
                    }

                    if (d.message) {
                        $('imp-message').style.display = '';
                        $('imp-message').textContent = d.message;
                    }
                    if (d.errors && d.errors.length) {
                        $('imp-errors').style.display = '';
                        $('imp-errors').querySelector('ul').innerHTML = '';
                        d.errors.forEach(e => {
                            const li = document.createElement('li');
                            li.textContent = e;
                            $('imp-errors').querySelector('ul').appendChild(li);
                        });
                    }
                    $('imp-reload').style.display = d.status === 'completed' ? '' : 'none';
                };

                const poll = () => fetch(box.dataset.url, { headers: { 'Accept': 'application/json' } })
                    .then(r => r.json())
                    .then(d => { render(d); if (d.running) setTimeout(poll, 2000); })
                    .catch(() => setTimeout(poll, 5000));

                poll();
            }

            const all = document.getElementById('check-all');
            const rows = document.querySelectorAll('.row-check');
            const btn = document.getElementById('bulk-delete-btn');
            const refresh = () => btn.disabled = ![...rows].some(r => r.checked);

            all.addEventListener('change', () => { rows.forEach(r => r.checked = all.checked); refresh(); });
            rows.forEach(r => r.addEventListener('change', refresh));
        });
    </script>
@endpush
