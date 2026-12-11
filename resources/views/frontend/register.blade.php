@extends('frontend.layouts.layout')

@section('title', 'Register')

@section('content')
  <main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="login-register container">
      <ul class="nav nav-tabs mb-5" role="tablist">
        <li class="nav-item" role="presentation">
          <a class="nav-link nav-link_underscore" href="{{ route('login') }}">Login</a>
        </li>
        <li class="nav-item" role="presentation">
          <a class="nav-link nav-link_underscore active" href="{{ route('register') }}">Register</a>
        </li>
      </ul>

      <div class="register-form">
        <form method="POST" action="{{ route('register.submit') }}" name="register-form">
          @csrf
          @foreach ([
              ['name', 'text', 'Full Name *', 'name'],
              ['email', 'email', 'Email address *', 'email'],
              ['phone', 'tel', 'Mobile (10 digit) *', 'tel'],
          ] as [$field, $type, $label, $auto])
            <div class="form-floating mb-3">
              <input id="{{ $field }}" type="{{ $type }}" name="{{ $field }}" value="{{ old($field) }}" required
                autocomplete="{{ $auto }}" placeholder="{{ $label }}" {{ $field === 'phone' ? 'maxlength=10 inputmode=numeric' : '' }}
                class="form-control form-control_gray @error($field) is-invalid @enderror" {{ $loop->first ? 'autofocus' : '' }}>
              <label for="{{ $field }}">{{ $label }}</label>
              @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          @endforeach

          <div class="form-floating mb-3">
            <input id="password" type="password" class="form-control form-control_gray @error('password') is-invalid @enderror"
              name="password" required autocomplete="new-password" placeholder="Password">
            <label for="password">Password * (kam se kam 8 characters)</label>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="form-floating mb-3">
            <input id="password-confirm" type="password" class="form-control form-control_gray"
              name="password_confirmation" required autocomplete="new-password" placeholder="Confirm Password">
            <label for="password-confirm">Confirm Password *</label>
          </div>

          <p class="small text-secondary mb-3">
            Your personal data will be used to process your orders and manage your account, as described in our
            <a href="{{ route('privacy.policy') }}">privacy policy</a>.
          </p>

          <button class="btn btn-primary w-100 text-uppercase" type="submit">Register</button>

          <div class="customer-option mt-4 text-center">
            <span class="text-secondary">Have an account?</span>
            <a href="{{ route('login') }}" class="btn-text">Login to your Account</a>
          </div>
        </form>
      </div>
    </section>
  </main>
@endsection
