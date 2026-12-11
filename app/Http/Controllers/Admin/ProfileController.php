<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Admin > Users: website pe register hue customers ki list.
 */
class ProfileController extends Controller
{
    public function AllUsers(Request $request)
    {
        $users = User::where('role', '!=', 'admin')
            ->withCount(['orders' => fn ($q) => $q->where('status', '!=', 'pending')])
            ->withSum(['orders' => fn ($q) => $q->where('payment_status', 'paid')], 'total')
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = '%' . $request->q . '%';
                $q->where(fn ($w) => $w->where('name', 'like', $s)->orWhere('email', 'like', $s)->orWhere('phone', 'like', $s));
            })
            ->latest()->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }
}
