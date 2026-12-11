@extends('frontend.layouts.layout')

@section('title', 'Login')

@section('content')
  <main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="login-register container">
      <ul class="nav nav-tabs mb-5" role="tablist">
        <li class="nav-item" role="presentation">
          <a class="nav-link nav-link_underscore active" href="{{ route('login') }}">Login</a>
        </li>
        <li class="nav-item" role="presentation">
          <a class="nav-link nav-link_underscore" href="{{ route('register') }}">Register</a>
        </li>
      </ul>

      @if (session('url.intended') && str_contains(session('url.intended'), 'checkout'))
        <div class="alert alert-info small">Order place karne ke liye login karein. Naye ho to pehle account banayein.</div>
      @endif

      <div class="login-form">
        <form method="POST" action="{{ route('login.submit') }}" name="login-form">
          @csrf
          <div class="form-floating mb-3">
            <input id="email" type="email" class="form-control form-control_gray @error('email') is-invalid @enderror"
              name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Email">
            <label for="email">Email address *</label>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="form-floating mb-3">
            <input id="password" type="password" class="form-control form-control_gray @error('password') is-invalid @enderror"
              name="password" required autocomplete="current-password" placeholder="Password">
            <label for="password">Password *</label>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember">Remember me</label>
          </div>

          <button class="btn btn-primary w-100 text-uppercase" type="submit">Log In</button>

          <div class="customer-option mt-4 text-center">
            <span class="text-secondary">No account yet?</span>
            <a href="{{ route('register') }}" class="btn-text">Create Account</a>
          </div>
        </form>
      </div>
    </section>
  </main>
@endsection
