<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function AllCoupons()
    {
        return view('admin/coupons/index');
    }

    public function AddCoupon()
    {
        return view('admin/coupons/create');
    }
}
