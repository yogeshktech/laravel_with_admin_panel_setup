<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BrandsController extends Controller
{
    public function AllBrands()
    {
        return view('admin/brands/index');
    }

    public function brandCreate()
    {
        return view('admin/brands/create');
    }
}
