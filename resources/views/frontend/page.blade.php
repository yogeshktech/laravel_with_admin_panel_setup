{{-- CMS page (About Us, Privacy Policy, Terms...). Content Admin > Pages se aata hai. --}}
@extends('frontend.layouts.layout')

@section('title', (string) ($page->meta_title ?: $page->title))
@section('meta_description', (string) $page->meta_description)

@section('content')
  <main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="container">
      <div class="mw-930">
        <h2 class="page-title">{{ $page->title }}</h2>
      </div>
    </section>

    <section class="container mb-5 pb-4">
      @if ($page->image)
        <img loading="lazy" class="w-100 h-auto d-block mb-5 cms-banner" src="{{ asset('storage/' . $page->image) }}" alt="{{ $page->title }}">
      @endif
      <div class="mw-930 cms-content">
        {!! $page->safe_content !!}
      </div>
    </section>
  </main>
@endsection
