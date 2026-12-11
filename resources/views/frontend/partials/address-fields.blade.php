{{--
    Address ke inputs. Name: prefix[field] (e.g. billing[city]). Prefix khaali ho to seedha field (account address form).
    Use: @include('frontend.partials.address-fields', ['prefix' => 'billing', 'value' => fn ($f) => old("billing.$f")])
--}}
@php
    $name = fn ($f) => $prefix ? "{$prefix}[{$f}]" : $f;
    $key = fn ($f) => $prefix ? "{$prefix}.{$f}" : $f;
    $fields = [
        ['name', 'Full Name *', 'col-md-6', 'name', true],
        ['phone', 'Mobile (10 digit) *', 'col-md-6', 'tel', true],
        ['company', 'Company Name (optional)', 'col-12', 'organization', false],
        ['address_line1', 'Address (House no, Building, Street) *', 'col-12', 'address-line1', true],
        ['address_line2', 'Area / Landmark (optional)', 'col-12', 'address-line2', false],
        ['city', 'City *', 'col-md-4', 'address-level2', true],
        ['state', 'State *', 'col-md-4', 'address-level1', true],
        ['pincode', 'Pincode *', 'col-md-4', 'postal-code', true],
    ];
@endphp
<div class="row g-3 mb-3" data-address-prefix="{{ $prefix }}">
    @foreach ($fields as [$f, $label, $col, $auto, $required])
        <div class="{{ $col }}">
            <label class="form-label small" for="{{ $prefix ?: 'addr' }}_{{ $f }}">{{ $label }}</label>
            <input type="{{ $f === 'phone' ? 'tel' : 'text' }}" id="{{ $prefix ?: 'addr' }}_{{ $f }}" name="{{ $name($f) }}"
                value="{{ $value($f) }}" autocomplete="{{ ($prefix === 'shipping' ? 'shipping ' : '') . $auto }}"
                class="form-control @error($key($f)) is-invalid @enderror" data-field="{{ $f }}"
                @if ($f === 'state') list="india-states" @endif
                @if ($f === 'phone') maxlength="10" inputmode="numeric" @endif
                @if ($f === 'pincode') maxlength="6" inputmode="numeric" @endif>
            @error($key($f))<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    @endforeach
</div>
