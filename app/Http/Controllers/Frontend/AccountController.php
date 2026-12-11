<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function login()
    {
        return view('frontend.login');
    }

    public function register()
    {
        return view('frontend.register');
    }

    public function myAccount()
    {
        return view('frontend.my-account');
    }

    public function accountAddress()
    {
        return view('frontend.account-address');
    }

    public function accountDetails()
    {
        return view('frontend.account-details');
    }

    public function accountOrders()
    {
        return view('frontend.account-orders');
    }

    public function accountOrderDetails()
    {
        return view('frontend.account-orders-details');
    }

    public function accountWishlist()
    {
        return view('frontend.account-wishlist');
    }
}
