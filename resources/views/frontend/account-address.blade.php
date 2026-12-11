@extends('frontend.layouts.layout')

@section('title', 'Addresses')

@section('content')
  <main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="my-account container mb-5">
      <h2 class="page-title">Addresses</h2>
      <div class="row">
        <div class="col-lg-3">
          @include('frontend.partials.account-nav')
        </div>
        <div class="col-lg-9">
          <p class="text-secondary">Ye addresses checkout pe ek click me bhar jaate hain.</p>

          <div class="row g-3 mb-4">
            @forelse ($addresses as $a)
              <div class="col-md-6">
                <div class="addr-card h-100 {{ $a->is_default ? 'is-active' : '' }}">
                  <strong>{{ $a->name }}</strong> @if ($a->is_default)<span class="badge bg-dark ms-1">Default</span>@endif
                  <div class="small text-secondary">{{ \App\Models\Order::formatAddress($a->toArray()) }}</div>
                  <div class="small text-secondary">Mobile: {{ $a->phone }}</div>
                  @if ($a->gstin)<div class="small text-secondary">GSTIN: {{ $a->gstin }}</div>@endif
                  <div class="d-flex gap-3 mt-2 small">
                    @unless ($a->is_default)
                      <form method="POST" action="{{ route('account.address.default', $a->id) }}">@csrf
                        <button class="btn btn-link p-0 small">Make default</button>
                      </form>
                    @endunless
                    <form method="POST" action="{{ route('account.address.delete', $a->id) }}" onsubmit="return confirm('Ye address delete karein?')">
                      @csrf @method('DELETE')
                      <button class="btn btn-link p-0 small text-danger">Delete</button>
                    </form>
                  </div>
                </div>
              </div>
            @empty
              <div class="col-12"><div class="border rounded p-3 text-secondary">Koi saved address nahi.</div></div>
            @endforelse
          </div>

          <h5 class="mb-3">Add New Address</h5>
          <form method="POST" action="{{ route('account.address.store') }}">
            @csrf
            @include('frontend.partials.address-fields', ['prefix' => '', 'value' => fn ($f) => old($f)])
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label small" for="gstin">GSTIN (optional)</label>
                <input type="text" id="gstin" name="gstin" maxlength="15" value="{{ old('gstin') }}"
                  class="form-control text-uppercase @error('gstin') is-invalid @enderror">
                @error('gstin')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>
            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" name="is_default" value="1" id="is_default">
              <label class="form-check-label" for="is_default">Default address banao</label>
            </div>
            <button class="btn-store">Save Address</button>
          </form>
          <datalist id="india-states">
            @foreach (['Andhra Pradesh', 'Assam', 'Bihar', 'Chandigarh', 'Chhattisgarh', 'Delhi', 'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jammu and Kashmir', 'Jharkhand', 'Karnataka', 'Kerala', 'Madhya Pradesh', 'Maharashtra', 'Odisha', 'Puducherry', 'Punjab', 'Rajasthan', 'Tamil Nadu', 'Telangana', 'Uttar Pradesh', 'Uttarakhand', 'West Bengal'] as $s)
              <option value="{{ $s }}">
            @endforeach
          </datalist>
        </div>
      </div>
    </section>
  </main>
@endsection
