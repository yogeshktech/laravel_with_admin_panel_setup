<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function allCart()
    {
        return view('frontend.cart');
    }

    public function checkout()
    {
        return view('frontend.checkout');
    }

    public function orderConfirmation()
    {
        return view('frontend.order-confirmation');
    }

    public function wishlist()
    {
        return view('frontend.wishlist');
    }
}
