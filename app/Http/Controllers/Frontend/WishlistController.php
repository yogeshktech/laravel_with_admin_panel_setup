<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * Wishlist (sirf login user ke liye, DB me save).
 */
class WishlistController extends Controller
{
    public function index(Request $request)
    {
        return view('frontend.wishlist', ['items' => $this->items($request)]);
    }

    public function account(Request $request)
    {
        return view('frontend.account-wishlist', ['items' => $this->items($request)]);
    }

    /** Heart pe click: hai to hatao, nahi hai to jodo. */
    public function toggle(Request $request)
    {
        $request->validate(['product_id' => ['required', 'integer']]);

        if (! $request->user()) {
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'login' => route('login'), 'message' => 'Wishlist ke liye pehle login karein.'], 401)
                : redirect()->guest(route('login'));
        }

        $product = Product::active()->findOrFail($request->product_id);
        $list = $request->user()->wishlist();

        if ($row = $list->where('product_id', $product->id)->first()) {
            $row->delete();
            $added = false;
        } else {
            $request->user()->wishlist()->create(['product_id' => $product->id]);
            $added = true;
        }

        $count = $request->user()->wishlist()->count();
        $message = $added ? 'Wishlist me add ho gaya.' : 'Wishlist se hata diya.';

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'added' => $added, 'count' => $count, 'message' => $message])
            : back()->with('success', $message);
    }

    private function items(Request $request)
    {
        return $request->user()->wishlist()
            ->with(['product' => fn ($q) => $q->with(['brand:id,brandname', 'category:id,categoryname,categoryslug'])])
            ->latest()->get()
            ->pluck('product')->filter(); // deleted product hat jaate hain
    }
}
