<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function AllCoupons()
    {
        $coupons = Coupon::latest()->paginate(10);
        return view('admin.coupons.index', compact('coupons'));
    }

    public function AddCoupon()
    {
        return view('admin.coupons.create');
    }

    public function CouponStore(Request $request)
    {
        // Code ko hamesha capital me save karo (off10 -> OFF10)
        $request->merge(['code' => strtoupper(trim($request->code))]);

        $request->validate($this->rules($request));

        $coupon = new Coupon();

        $coupon->code = $request->code;
        $coupon->type = $request->type;
        $coupon->value = $request->value;
        $coupon->cart_value = $request->cart_value;
        $coupon->expiry_date = $request->expiry_date;
        $coupon->status = $request->status;

        $coupon->save();

        return redirect()->route('admin.coupons')
            ->with('success', 'Coupon successfully added');
    }

    public function CouponEdit($id)
    {
        $coupon = Coupon::findOrFail($id);
        return view('admin.coupons.update', compact('coupon'));
    }

    public function CouponUpdate(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        $request->merge(['code' => strtoupper(trim($request->code))]);

        $request->validate($this->rules($request, $coupon->id));

        $coupon->code = $request->code;
        $coupon->type = $request->type;
        $coupon->value = $request->value;
        $coupon->cart_value = $request->cart_value;
        $coupon->expiry_date = $request->expiry_date;
        $coupon->status = $request->status;

        $coupon->save();

        return redirect()->route('admin.coupons')
            ->with('success', 'Coupon updated successfully!');
    }

    public function CouponDelete($id)
    {
        $coupon = Coupon::findOrFail($id);

        $coupon->delete();

        return redirect()->route('admin.coupons')
            ->with('success', 'Coupon deleted successfully!');
    }

    // Store aur Update dono ke rules same hain, isliye ek jagah rakhe
    private function rules(Request $request, $ignoreId = null)
    {
        return [
            'code' => 'required|string|max:50|alpha_num|unique:coupons,code' . ($ignoreId ? ',' . $ignoreId : ''),
            'type' => 'required|in:fixed,percent',
            // Percent coupon 100% se zyada nahi ho sakta
            'value' => 'required|numeric|min:1' . ($request->type == 'percent' ? '|max:100' : ''),
            'cart_value' => 'required|numeric|min:0',
            'expiry_date' => 'required|date' . ($ignoreId ? '' : '|after_or_equal:today'),
            'status' => 'required|boolean',
        ];
    }
}
