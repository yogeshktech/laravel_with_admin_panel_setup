@extends('frontend.layouts.layout')

@section('title', 'Wishlist')

@section('content')
  <main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="container mb-5">
      <h2 class="page-title">Wishlist <span class="fs-6 text-secondary">({{ $items->count() }})</span></h2>
      @include('frontend.partials.wishlist-grid', ['items' => $items, 'cols' => 'row-cols-xl-5'])
    </section>
  </main>
@endsection
