@extends('admin.layouts.layout')

@section('title', 'Edit Coupon')

@section('content')
    <div class="main-content-inner">
        <div class="main-content-wrap">
            <div class="flex items-center flex-wrap justify-between gap20 mb-27">
                <h3>Edit Coupon</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                    <li>
                        <a href="{{ route('admin.dashboard') }}">
                            <div class="text-tiny">Dashboard</div>
                        </a>
                    </li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li>
                        <a href="{{ route('admin.coupons') }}">
                            <div class="text-tiny">Coupons</div>
                        </a>
                    </li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li>
                        <div class="text-tiny">Edit Coupon</div>
                    </li>
                </ul>
            </div>

            <div class="wg-box">
                <form class="form-new-product form-style-1" method="POST"
                    action="{{ route('admin.coupon.update', $coupon->id) }}">

                    @csrf
                    @method('PUT')

                    {{-- Code --}}
                    <fieldset class="name">
                        <div class="body-title">Coupon Code <span class="tf-color-1">*</span></div>
                        <input class="flex-grow" type="text" placeholder="e.g. OFF10" name="code"
                            value="{{ old('code', $coupon->code) }}" style="text-transform: uppercase;" required>
                    </fieldset>
                    @error('code')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Type --}}
                    <fieldset class="category">
                        <div class="body-title">Coupon Type <span class="tf-color-1">*</span></div>
                        <div class="select flex-grow">
                            <select name="type" required>
                                <option value="fixed" {{ old('type', $coupon->type) == 'fixed' ? 'selected' : '' }}>
                                    Fixed (₹ off)</option>
                                <option value="percent" {{ old('type', $coupon->type) == 'percent' ? 'selected' : '' }}>
                                    Percent (% off)</option>
                            </select>
                        </div>
                    </fieldset>
                    @error('type')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Value --}}
                    <fieldset class="name">
                        <div class="body-title">Value <span class="tf-color-1">*</span></div>
                        <input class="flex-grow" type="number" step="0.01" min="1" placeholder="Coupon Value"
                            name="value" value="{{ old('value', $coupon->value) }}" required>
                    </fieldset>
                    @error('value')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Cart Value --}}
                    <fieldset class="name">
                        <div class="body-title">Minimum Cart Value <span class="tf-color-1">*</span></div>
                        <input class="flex-grow" type="number" step="0.01" min="0" placeholder="Cart Value"
                            name="cart_value" value="{{ old('cart_value', $coupon->cart_value) }}" required>
                    </fieldset>
                    @error('cart_value')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Expiry Date --}}
                    <fieldset class="name">
                        <div class="body-title">Expiry Date <span class="tf-color-1">*</span></div>
                        <input class="flex-grow" type="date" name="expiry_date"
                            value="{{ old('expiry_date', $coupon->expiry_date->format('Y-m-d')) }}" required>
                    </fieldset>
                    @error('expiry_date')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                    {{-- Status --}}
                    <fieldset>
                        <div class="body-title">Status</div>
                        <select name="status">
                            <option value="1" {{ old('status', $coupon->status) == '1' ? 'selected' : '' }}>Active
                            </option>
                            <option value="0" {{ old('status', $coupon->status) == '0' ? 'selected' : '' }}>Inactive
                            </option>
                        </select>
                    </fieldset>

                    <div class="bot">
                        <div></div>
                        <button class="tf-button w208" type="submit">Update Coupon</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
