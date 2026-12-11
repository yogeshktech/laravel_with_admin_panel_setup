<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'product_name', 'product_code', 'product_image', 'quantity',
        'unit_price', 'unit_price_excl', 'tax_amount', 'total',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getImageUrlAttribute()
    {
        $img = trim(explode(',', (string) $this->product_image)[0]);

        return $img === '' ? null : (Str::startsWith($img, 'http') ? $img : asset('storage/' . $img));
    }
}
