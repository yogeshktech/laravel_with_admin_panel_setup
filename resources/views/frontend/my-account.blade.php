@extends('frontend.layouts.layout')

@section('title', 'My Account')

@section('content')
  <main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="my-account container mb-5">
      <h2 class="page-title">My Account</h2>
      <div class="row">
        <div class="col-lg-3">
          @include('frontend.partials.account-nav')
        </div>
        <div class="col-lg-9">
          <p>Hello <strong>{{ $user->name }}</strong> ({{ $user->email }})</p>

          <div class="row g-3 mb-4">
            <div class="col-sm-4">
              <a href="{{ route('account.orders') }}" class="acc-stat"><i class="fa fa-shopping-bag"></i><strong>{{ $orderCount }}</strong><span>Orders</span></a>
            </div>
            <div class="col-sm-4">
              <a href="{{ route('account.address') }}" class="acc-stat"><i class="fa fa-map-marker"></i><strong>{{ $addressCount }}</strong><span>Addresses</span></a>
            </div>
            <div class="col-sm-4">
              <a href="{{ route('account.details') }}" class="acc-stat"><i class="fa fa-user"></i><strong>Profile</strong><span>Edit details & password</span></a>
            </div>
          </div>

          <h5 class="mb-3">Recent Orders</h5>
          @include('frontend.partials.orders-table', ['orders' => $recentOrders])
          @if ($orderCount > 5)
            <a href="{{ route('account.orders') }}" class="btn-store-outline mt-3">All Orders</a>
          @endif
        </div>
      </div>
    </section>
  </main>
@endsection
