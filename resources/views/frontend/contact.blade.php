@extends('frontend.layouts.layout')

@section('title', 'Contact Us')

@php
    $product = request('product');
    $defaultMessage = $product ? "Bulk quote required for product: $product\nQuantity: " : '';
    $user = auth()->user();
@endphp

@section('content')
  <main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="container">
      <h2 class="page-title">Contact Us</h2>
    </section>

    <section class="container mb-5">
      <div class="row g-4">
        {{-- Contact details (Admin > Site Settings se) --}}
        <div class="col-lg-5">
          <div class="order-box h-100">
            <h5 class="order-box__title">{{ $site['site_name'] }}</h5>
            <ul class="contact-list list-unstyled mb-0">
              @if ($site['address'])
                <li><i class="fa fa-map-marker"></i><div><strong>Address</strong><span>{!! nl2br(e($site['address'])) !!}</span></div></li>
              @endif
              @if ($site['phone'])
                <li><i class="fa fa-phone"></i><div><strong>Phone</strong><a href="{{ $site['phone_link'] }}">{{ $site['phone'] }}</a></div></li>
              @endif
              @if ($site['whatsapp'])
                <li><i class="fa fa-whatsapp"></i><div><strong>WhatsApp</strong><a href="{{ $site['whatsapp_link'] }}" target="_blank" rel="noopener">{{ $site['whatsapp'] }}</a></div></li>
              @endif
              @if ($site['email'])
                <li><i class="fa fa-envelope"></i><div><strong>Email</strong><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></div></li>
              @endif
              @if ($site['working_hours'])
                <li><i class="fa fa-clock-o"></i><div><strong>Working Hours</strong><span>{{ $site['working_hours'] }}</span></div></li>
              @endif
              @if ($site['gstin'])
                <li><i class="fa fa-file-text-o"></i><div><strong>GSTIN</strong><span>{{ $site['gstin'] }}</span></div></li>
              @endif
            </ul>
          </div>
        </div>

        {{-- Form --}}
        <div class="col-lg-7">
          <div class="order-box">
            <h5 class="order-box__title">{{ $product ? 'Bulk / Price Enquiry' : 'Get In Touch' }}</h5>
            <form method="POST" action="{{ route('contact.submit') }}">
              @csrf
              {{-- Honeypot: insaan ko nahi dikhta, bots bhar dete hain --}}
              <input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="d-none" aria-hidden="true">

              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label small" for="c_name">Name *</label>
                  <input type="text" id="c_name" name="name" value="{{ old('name', $user?->name) }}" required
                    class="form-control @error('name') is-invalid @enderror">
                  @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                  <label class="form-label small" for="c_phone">Phone *</label>
                  <input type="tel" id="c_phone" name="phone" value="{{ old('phone', $user?->phone) }}" required maxlength="15"
                    class="form-control @error('phone') is-invalid @enderror">
                  @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                  <label class="form-label small" for="c_email">Email *</label>
                  <input type="email" id="c_email" name="email" value="{{ old('email', $user?->email) }}" required
                    class="form-control @error('email') is-invalid @enderror">
                  @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                  <label class="form-label small" for="c_subject">Subject</label>
                  <input type="text" id="c_subject" name="subject" value="{{ old('subject', $product ? 'Bulk enquiry: ' . $product : '') }}"
                    class="form-control @error('subject') is-invalid @enderror">
                  @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                  <label class="form-label small" for="c_message">Message *</label>
                  <textarea id="c_message" name="message" rows="6" required
                    class="form-control @error('message') is-invalid @enderror">{{ old('message', $defaultMessage) }}</textarea>
                  @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
              </div>
              <button type="submit" class="btn-store mt-3 px-5">Send Message</button>
            </form>
          </div>
        </div>
      </div>

      @if ($site['map_embed_url'])
        <div class="contact-map mt-4">
          <iframe src="{{ $site['map_embed_url'] }}" width="100%" height="380" style="border:0" allowfullscreen loading="lazy"
            referrerpolicy="no-referrer-when-downgrade" title="Map"></iframe>
        </div>
      @endif
    </section>
  </main>
@endsection
