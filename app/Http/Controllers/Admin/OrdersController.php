<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrdersController extends Controller
{
    public function AllOrders()
    {
        return view('admin/orders/index');
    }

    public function OrdersDetails()
    {
        return view("admin/orders/order-details");
    }
}
