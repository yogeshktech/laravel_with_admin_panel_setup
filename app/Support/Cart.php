<?php

namespace App\Support;

use App\Models\Product;

/**
 * Session wala cart: session('cart') = [product_id => quantity].
 * "Buy Now" ka alag session('buy_now') hota hai, taaki normal cart chhua na jaaye.
 *
 * Use:
 *   Cart::add($product, 2);
 *   Cart::lines();            // checkout/cart page ke liye har line ka hisaab
 *   Cart::totals();           // subtotal, GST, shipping, total
 *   Cart::lines('buy_now');   // Buy Now wala item
 */
class Cart
{
    public const CART = 'cart';
    public const BUY_NOW = 'buy_now';

    public static function items($key = self::CART)
    {
        return session($key, []);
    }

    public static function count()
    {
        return array_sum(self::items());
    }

    /**
     * Quantity ko sahi range me rakho: kam se kam MOQ, aur stock se zyada nahi.
     */
    public static function clampQty(Product $product, $qty)
    {
        $qty = max((int) $qty, $product->min_order_qty ?: 1);

        return $product->in_stock > 0 ? min($qty, $product->in_stock) : $qty;
    }

    public static function add(Product $product, $qty = 1)
    {
        $items = self::items();
        $items[$product->id] = self::clampQty($product, ($items[$product->id] ?? 0) + $qty);
        session([self::CART => $items]);
    }

    public static function update(Product $product, $qty)
    {
        $items = self::items();
        if (isset($items[$product->id])) {
            $items[$product->id] = self::clampQty($product, $qty);
            session([self::CART => $items]);
        }
    }

    public static function remove($productId)
    {
        $items = self::items();
        unset($items[$productId]);
        session([self::CART => $items]);
    }

    public static function setBuyNow(Product $product, $qty)
    {
        session([self::BUY_NOW => [$product->id => self::clampQty($product, $qty)]]);
    }

    public static function clear($key = self::CART)
    {
        session()->forget($key);
    }

    /**
     * Har line: product, qty, unit price (GST ke saath / bina), line ka GST aur total.
     * Jo product ab active nahi ya jiski price 0 hai wo cart se hat jaata hai.
     */
    public static function lines($key = self::CART)
    {
        $items = self::items($key);
        if (! $items) {
            return collect();
        }

        $products = Product::active()->with('brand:id,brandname')->whereIn('id', array_keys($items))->get()->keyBy('id');

        $lines = collect();
        foreach ($items as $id => $qty) {
            $product = $products[$id] ?? null;
            if (! $product || $product->price <= 0) {
                continue;
            }

            $unit = (float) $product->price;                       // GST ke saath
            $unitExcl = (float) ($product->price_excl_gst ?? $unit); // GST ke bina (na pata ho to same)
            $lines->push((object) [
                'product' => $product,
                'qty' => $qty,
                'unit_price' => $unit,
                'unit_price_excl' => $unitExcl,
                'tax' => round(($unit - $unitExcl) * $qty, 2),
                'total' => round($unit * $qty, 2),
            ]);
        }

        // Hat chuke products session se bhi hata do
        if ($lines->count() !== count($items)) {
            session([$key => $lines->mapWithKeys(fn ($l) => [$l->product->id => $l->qty])->all()]);
        }

        return $lines;
    }

    public static function totals($lines)
    {
        $total = round($lines->sum('total'), 2);
        $tax = round($lines->sum('tax'), 2);

        $shipping = (float) config('shop.shipping_charge');
        $freeAbove = (float) config('shop.free_shipping_above');
        if ($lines->isEmpty() || ($freeAbove > 0 && $total >= $freeAbove)) {
            $shipping = 0;
        }

        return [
            'subtotal' => round($total - $tax, 2), // GST ke bina
            'tax' => $tax,
            'items_total' => $total,               // GST ke saath
            'shipping' => $shipping,
            'grand_total' => round($total + $shipping, 2),
        ];
    }
}
