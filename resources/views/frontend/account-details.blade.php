@extends('frontend.layouts.layout')

@section('title', 'Account Details')

@section('content')
  <main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="my-account container mb-5">
      <h2 class="page-title">Account Details</h2>
      <div class="row">
        <div class="col-lg-3">
          @include('frontend.partials.account-nav')
        </div>
        <div class="col-lg-9">
          <form method="POST" action="{{ route('account.details.update') }}" class="mb-5">
            @csrf @method('PUT')
            <div class="row g-3">
              @foreach ([['name', 'Full Name *', 'text'], ['email', 'Email *', 'email'], ['phone', 'Mobile', 'tel']] as [$f, $label, $type])
                <div class="col-md-6">
                  <label class="form-label small" for="{{ $f }}">{{ $label }}</label>
                  <input type="{{ $type }}" id="{{ $f }}" name="{{ $f }}" value="{{ old($f, $user->$f) }}"
                    class="form-control @error($f) is-invalid @enderror">
                  @error($f)<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
              @endforeach
            </div>
            <button class="btn-store mt-3">Save Details</button>
          </form>

          <h5 class="mb-3">Change Password</h5>
          <form method="POST" action="{{ route('account.password.update') }}">
            @csrf @method('PUT')
            <div class="row g-3">
              @foreach ([['current_password', 'Current Password *'], ['password', 'New Password * (8+ characters)'], ['password_confirmation', 'Confirm New Password *']] as [$f, $label])
                <div class="col-md-6">
                  <label class="form-label small" for="{{ $f }}">{{ $label }}</label>
                  <input type="password" id="{{ $f }}" name="{{ $f }}" autocomplete="{{ $f === 'current_password' ? 'current-password' : 'new-password' }}"
                    class="form-control @error($f) is-invalid @enderror">
                  @error($f)<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
              @endforeach
            </div>
            <button class="btn-store mt-3">Change Password</button>
          </form>
        </div>
      </div>
    </section>
  </main>
@endsection
