@extends('frontend.layouts.layout')

@section('title', 'Checkout')

@php
    $money = fn ($v) => \App\Models\Product::money($v);
    $states = ['Andaman and Nicobar Islands', 'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chandigarh', 'Chhattisgarh',
        'Dadra and Nagar Haveli and Daman and Diu', 'Delhi', 'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jammu and Kashmir',
        'Jharkhand', 'Karnataka', 'Kerala', 'Ladakh', 'Lakshadweep', 'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya',
        'Mizoram', 'Nagaland', 'Odisha', 'Puducherry', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura',
        'Uttar Pradesh', 'Uttarakhand', 'West Bengal'];

    // Pehli baar: default saved address (ya user ka naam/phone) se bharo
    $prefill = fn ($f) => old("billing.$f", $default?->$f ?? match ($f) { 'name' => $user->name, 'phone' => $user->phone, default => null });
    $sameAsBilling = old('same_as_billing', '1') == '1';
    $payment = old('payment_method', $razorpayReady ? 'razorpay' : 'cod');
@endphp

@section('content')
  <main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="shop-checkout container mb-5">
      <h2 class="page-title">Billing & Shipping</h2>
      @include('frontend.partials.checkout-steps', ['step' => 2])

      @if ($mode === 'buy_now')
        <div class="alert alert-info small">Buy Now: sirf is product ka order ban raha hai. Aapka cart waisa hi rahega.</div>
      @endif

      @if ($errors->any())
        <div class="alert alert-danger small">Kuch fields sahi nahi hain, neeche check karein.</div>
      @endif

      <form method="POST" action="{{ route('checkout.place') }}" id="checkout-form">
        @csrf
        <input type="hidden" name="mode" value="{{ $mode }}">

        <div class="row g-4">
          <div class="col-lg-7">

            {{-- Saved addresses --}}
            @if ($addresses->isNotEmpty())
              <h5 class="mb-3">Saved Addresses</h5>
              <div class="row g-2 mb-4">
                @foreach ($addresses as $a)
                  <div class="col-md-6">
                    <button type="button" class="addr-card w-100 text-start js-use-address {{ $default && $default->id === $a->id ? 'is-active' : '' }}"
                      data-address="{{ json_encode($a->only(['name', 'phone', 'company', 'gstin', 'address_line1', 'address_line2', 'city', 'state', 'pincode'])) }}">
                      <strong>{{ $a->name }}</strong> @if ($a->is_default)<span class="badge bg-dark ms-1">Default</span>@endif
                      <div class="small text-secondary">{{ \App\Models\Order::formatAddress($a->toArray()) }}</div>
                      <div class="small text-secondary">{{ $a->phone }}</div>
                    </button>
                  </div>
                @endforeach
              </div>
            @endif

            <h5 class="mb-3">Billing Address</h5>
            @include('frontend.partials.address-fields', ['prefix' => 'billing', 'value' => $prefill])

            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <label class="form-label small" for="gstin">GSTIN (optional, GST invoice ke liye)</label>
                <input type="text" id="gstin" name="gstin" maxlength="15" value="{{ old('gstin', $default?->gstin) }}"
                  class="form-control text-uppercase @error('gstin') is-invalid @enderror" placeholder="22AAAAA0000A1Z5">
                @error('gstin')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>

            <div class="form-check mb-3">
              <input type="hidden" name="same_as_billing" value="0">
              <input class="form-check-input" type="checkbox" name="same_as_billing" value="1" id="same_as_billing" {{ $sameAsBilling ? 'checked' : '' }}>
              <label class="form-check-label" for="same_as_billing">Shipping address billing jaisa hi hai</label>
            </div>

            <div id="shipping-fields" class="{{ $sameAsBilling ? 'd-none' : '' }}">
              <h5 class="mb-3">Shipping Address</h5>
              @include('frontend.partials.address-fields', ['prefix' => 'shipping', 'value' => fn ($f) => old("shipping.$f")])
            </div>

            <div class="form-check mb-4">
              <input class="form-check-input" type="checkbox" name="save_address" value="1" id="save_address" {{ old('save_address', $addresses->isEmpty()) ? 'checked' : '' }}>
              <label class="form-check-label" for="save_address">Ye address agli baar ke liye save karo</label>
            </div>

            <label class="form-label small" for="notes">Order notes (optional)</label>
            <textarea id="notes" name="notes" rows="3" class="form-control mb-3" placeholder="Delivery ke liye koi instruction...">{{ old('notes') }}</textarea>
          </div>

          <div class="col-lg-5">
            <div class="order-box mb-3">
              <h5 class="order-box__title">Your Order ({{ $lines->sum('qty') }} items)</h5>
              @foreach ($lines as $line)
                <div class="checkout-item">
                  <img src="{{ $line->product->image_url ?? asset('frontend/assets/images/products/product_0.jpg') }}" alt="">
                  <div class="flex-grow-1">
                    <div class="checkout-item__name">{{ $line->product->name }}</div>
                    <div class="small text-secondary">{{ $line->qty }} × {{ $money($line->unit_price) }}</div>
                  </div>
                  <div class="fw-semibold text-nowrap">{{ $money($line->total) }}</div>
                </div>
              @endforeach
            </div>

            @include('frontend.partials.order-totals', ['totals' => $totals, 'title' => 'Price Details'])

            <div class="order-box mt-3">
              <h5 class="order-box__title">Payment Method</h5>
              @if ($razorpayReady)
                <label class="pay-option">
                  <input type="radio" name="payment_method" value="razorpay" {{ $payment === 'razorpay' ? 'checked' : '' }}>
                  <span><strong>Pay Online</strong><small>UPI, Cards, Net Banking, Wallets (Razorpay)</small></span>
                </label>
              @endif
              @if ($codEnabled)
                <label class="pay-option">
                  <input type="radio" name="payment_method" value="cod" {{ $payment === 'cod' ? 'checked' : '' }}>
                  <span><strong>Cash on Delivery</strong><small>Delivery ke time payment</small></span>
                </label>
              @endif
              @if (! $razorpayReady && ! $codEnabled)
                <div class="alert alert-warning small mb-0">Abhi koi payment method available nahi hai. Kripya hume contact karein.</div>
              @endif
              @error('payment_method')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn-store w-100 py-3 mt-3" {{ $razorpayReady || $codEnabled ? '' : 'disabled' }}>
              Place Order · {{ $money($totals['grand_total']) }}
            </button>
            <p class="small text-secondary text-center mt-2">
              Order place karke aap hamari <a href="{{ route('terms.conditions') }}">terms</a> maante hain.
            </p>
          </div>
        </div>
      </form>
    </section>
  </main>

  <datalist id="india-states">
    @foreach ($states as $s)<option value="{{ $s }}">@endforeach
  </datalist>
@endsection
