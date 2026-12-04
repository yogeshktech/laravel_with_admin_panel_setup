<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function AdminLogin()
    {
        return view('admin/login');
    }

    public function AdminLoggedin(Request $request)
    {
        // Step 1: Validate login fields
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        // Step 2: Check email and password
        if(Auth::attempt($credentials))
        {
            // Step 3: Check admin role
            if(Auth::user()->role !=='admin')
            {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'You are not authorized as admin.',
                ]);
            }
            // Step 4: Regenerate session
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }
        return back()->withErrors([
            'email' => 'Invalid email or Password',
        ]);

        
    }

    public function AdminLogout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
