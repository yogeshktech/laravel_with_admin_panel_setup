<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index()
    {
        return view('frontend.index');
    }

    public function Aboutus()
    {
        return view('frontend.about');
    }

    public function Contactus()
    {
        return view('frontend.contact');
    }

    public function PrivacyPolicy()
    {
        return view('frontend.privacy-policy');
    }

    public function TermsConditions()
    {
        return view('frontend.terms-conditions');
    }
}
