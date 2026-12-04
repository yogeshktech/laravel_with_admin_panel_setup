<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function AllCategory()
    {
        return view('admin/category/index');
    }

    public function CategoryCreate()
    {
        return view('admin/category/create');
    }
}
