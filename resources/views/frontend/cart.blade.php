@extends('frontend.layouts.layout')

@section('title', 'Cart')

@php $money = fn ($v) => \App\Models\Product::money($v); @endphp

@section('content')
  <main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="shop-checkout container mb-5">
      <h2 class="page-title">Cart</h2>
      @include('frontend.partials.checkout-steps', ['step' => 1])

      @if ($lines->isEmpty())
        <div class="text-center py-5">
          <i class="fa fa-shopping-cart fa-3x text-secondary mb-3"></i>
          <h5>Aapka cart khaali hai</h5>
          <p class="text-secondary">Products dekhiye aur cart me add kariye.</p>
          <a href="{{ route('shop') }}" class="btn-store">Continue Shopping</a>
        </div>
      @else
        <div class="row g-4">
          <div class="col-lg-8">
            <form method="POST" action="{{ route('cart.update') }}" id="cart-form">
              @csrf
              <div class="table-responsive">
                <table class="table cart-tbl align-middle">
                  <thead>
                    <tr>
                      <th colspan="2">Product</th>
                      <th class="text-end">Price</th>
                      <th class="text-center">Quantity</th>
                      <th class="text-end">Total</th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($lines as $line)
                      @php $p = $line->product; @endphp
                      <tr>
                        <td style="width:84px">
                          <a href="{{ route('product.details', $p->slug) }}">
                            <img src="{{ $p->image_url ?? asset('frontend/assets/images/products/product_0.jpg') }}" alt="" class="cart-tbl__img">
                          </a>
                        </td>
                        <td>
                          <a href="{{ route('product.details', $p->slug) }}" class="cart-tbl__name">{{ $p->name }}</a>
                          <div class="small text-secondary">
                            @if ($p->brand){{ $p->brand->brandname }} · @endif
                            @if ($p->product_code)Code: {{ $p->product_code }}@endif
                          </div>
                          @if ($p->min_order_qty > 1)<div class="small text-secondary">MOQ {{ $p->min_order_qty }}</div>@endif
                        </td>
                        <td class="text-end text-nowrap">
                          {{ $money($line->unit_price_excl) }}<div class="small text-secondary">{{ $money($line->unit_price) }} incl. GST</div>
                        </td>
                        <td class="text-center">
                          <div class="pd-qty mx-auto">
                            <button type="button" data-qty="-">−</button>
                            <input type="number" name="qty[{{ $p->id }}]" value="{{ $line->qty }}" min="{{ max(1, $p->min_order_qty) }}"
                              @if ($p->in_stock > 0) max="{{ $p->in_stock }}" @endif aria-label="Quantity">
                            <button type="button" data-qty="+">+</button>
                          </div>
                        </td>
                        <td class="text-end fw-semibold text-nowrap">{{ $money($line->total) }}</td>
                        <td class="text-end">
                          <button type="submit" form="remove-{{ $p->id }}" class="btn btn-link text-danger p-0" title="Remove">
                            <i class="fa fa-trash"></i>
                          </button>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
              <div class="d-flex justify-content-between flex-wrap gap-2">
                <a href="{{ route('shop') }}" class="btn-store-outline">← Continue Shopping</a>
                <button type="submit" class="btn-store-outline">Update Cart</button>
              </div>
            </form>

            {{-- Remove ke forms bahar (form ke andar form nahi ho sakta) --}}
            @foreach ($lines as $line)
              <form id="remove-{{ $line->product->id }}" method="POST" action="{{ route('cart.remove', $line->product->id) }}" class="d-none">
                @csrf @method('DELETE')
              </form>
            @endforeach
          </div>

          <div class="col-lg-4">
            @include('frontend.partials.order-totals', ['totals' => $totals])
            <a href="{{ route('checkout') }}" class="btn-store w-100 py-3 mt-3">Proceed to Checkout</a>
            @guest
              <p class="small text-secondary text-center mt-2">Checkout ke liye login karna hoga.</p>
            @endguest
          </div>
        </div>
      @endif
    </section>
  </main>
@endsection
