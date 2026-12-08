<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'type',
        'value',
        'cart_value',
        'expiry_date',
        'status',
    ];

    // expiry_date ko Carbon date object bana deta hai (->format(), ->isPast() use kar sakte ho)
    protected $casts = [
        'expiry_date' => 'date',
    ];

    // Coupon expire ho gaya? (aaj ka din abhi valid hai)
    public function isExpired()
    {
        return $this->expiry_date->endOfDay()->isPast();
    }
}
