<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    public function Settings()
    {
        // Jo admin login hai uska data form me bhejo
        $user = Auth::user();
        return view('admin.settings.index', compact('user'));
    }

    // Name, email, phone, address update
    public function ProfileUpdate(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            // Email unique ho, lekin khud ka email allowed hai
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => 'nullable|digits_between:10,15',
            'address' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;

        if ($request->hasFile('image')) {
            // Purani image storage se hata do
            if ($user->image) {
                Storage::disk('public')->delete($user->image);
            }
            $user->image = $request->file('image')->store('profile', 'public');
        }

        $user->save();

        return redirect()->route('admin.settings')
            ->with('success', 'Profile updated successfully!');
    }

    // Password change
    public function PasswordUpdate(Request $request)
    {
        $request->validate([
            // current_password rule khud check karta hai ki purana password sahi hai ya nahi
            'old_password' => 'required|current_password',
            // confirmed = new_password_confirmation field se match hona chahiye
            'new_password' => 'required|string|min:8|confirmed|different:old_password',
        ], [
            'old_password.current_password' => 'Old password galat hai.',
            'new_password.different' => 'New password purane password se alag hona chahiye.',
            'new_password.confirmed' => 'New password aur confirm password match nahi kar rahe.',
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('admin.settings')
            ->with('password_success', 'Password changed successfully!');
    }
}
