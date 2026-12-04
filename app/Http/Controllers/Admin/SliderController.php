<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function AllSlide()
    {
        return view('admin/sliders/index');
    }

    public function AddSlide()
    {
        return view('admin/sliders/create');
    }
}
