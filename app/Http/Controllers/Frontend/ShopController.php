<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function allShop()
    {
        return view('frontend.shop');
    }

    public function productDetails()
    {
        return view('frontend.details');
    }
}
