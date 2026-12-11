@extends('frontend.layouts.layout')

@section('title', 'Wishlist')

@section('content')
  <main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="my-account container mb-5">
      <h2 class="page-title">Wishlist</h2>
      <div class="row">
        <div class="col-lg-3">
          @include('frontend.partials.account-nav')
        </div>
        <div class="col-lg-9">
          @include('frontend.partials.wishlist-grid', ['items' => $items])
        </div>
      </div>
    </section>
  </main>
@endsection
