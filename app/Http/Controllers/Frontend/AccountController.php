<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\Shiprocket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Customer ka "My Account" (sab routes 'auth' middleware ke andar hain).
 */
class AccountController extends Controller
{
    public function myAccount(Request $request)
    {
        $user = $request->user();
        $orders = $user->orders()->where('status', '!=', 'pending');

        return view('frontend.my-account', [
            'user' => $user,
            'recentOrders' => (clone $orders)->withCount('items')->latest()->take(5)->get(),
            'orderCount' => (clone $orders)->count(),
            'addressCount' => $user->addresses()->count(),
        ]);
    }

    // ---------------- Orders ----------------

    public function accountOrders(Request $request)
    {
        $orders = $request->user()->orders()
            ->where('status', '!=', 'pending') // adhoora (payment na hua) order list me nahi
            ->withCount('items')->latest()->paginate(10);

        return view('frontend.account-orders', compact('orders'));
    }

    public function accountOrderDetails(Request $request, $number)
    {
        $order = $this->ownOrder($request, $number);

        return view('frontend.account-orders-details', compact('order'));
    }

    public function trackOrder(Request $request, Shiprocket $shiprocket, $number)
    {
        $order = $this->ownOrder($request, $number);

        if ($order->shiprocket_shipment_id && $shiprocket->isConfigured()) {
            try {
                $shiprocket->track($order);
            } catch (\Throwable $e) {
                report($e);
                return back()->with('error', 'Tracking abhi update nahi ho payi.');
            }
        }

        return back()->with('success', 'Tracking update ho gayi.');
    }

    // ---------------- Addresses ----------------

    public function accountAddress(Request $request)
    {
        $addresses = $request->user()->addresses()->orderByDesc('is_default')->latest()->get();

        return view('frontend.account-address', compact('addresses'));
    }

    public function addressStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^[6-9][0-9]{9}$/'],
            'company' => ['nullable', 'string', 'max:255'],
            'gstin' => ['nullable', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][0-9A-Z]Z[0-9A-Z]$/i'],
            'address_line1' => ['required', 'string', 'max:255'],
            'address_line2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pincode' => ['required', 'digits:6'],
        ], ['phone.regex' => '10 digit ka sahi mobile number daalein.', 'gstin.regex' => 'GSTIN sahi format me nahi hai.']);

        $user = $request->user();
        $data['gstin'] = isset($data['gstin']) ? strtoupper($data['gstin']) : null;
        $makeDefault = $request->boolean('is_default') || ! $user->addresses()->exists();
        if ($makeDefault) {
            $user->addresses()->update(['is_default' => false]);
        }
        $user->addresses()->create($data + ['is_default' => $makeDefault]);

        return redirect()->route('account.address')->with('success', 'Address save ho gaya.');
    }

    public function addressDefault(Request $request, $id)
    {
        $user = $request->user();
        $address = $user->addresses()->findOrFail($id);
        $user->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return back()->with('success', 'Default address badal gaya.');
    }

    public function addressDelete(Request $request, $id)
    {
        $user = $request->user();
        $address = $user->addresses()->findOrFail($id);
        $address->delete();

        if ($address->is_default && $next = $user->addresses()->latest()->first()) {
            $next->update(['is_default' => true]);
        }

        return back()->with('success', 'Address delete ho gaya.');
    }

    // ---------------- Profile ----------------

    public function accountDetails(Request $request)
    {
        return view('frontend.account-details', ['user' => $request->user()]);
    }

    public function updateDetails(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'regex:/^[6-9][0-9]{9}$/'],
        ], ['phone.regex' => '10 digit ka sahi mobile number daalein.']);

        $user->update($data);

        return back()->with('success', 'Profile update ho gaya.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password badal gaya.');
    }


    private function ownOrder(Request $request, $number)
    {
        return Order::with('items.product:id,slug')->where('order_number', $number)
            ->where('user_id', $request->user()->id)->firstOrFail();
    }
}
