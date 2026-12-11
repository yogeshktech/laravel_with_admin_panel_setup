<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'user_id', 'name', 'phone', 'company', 'gstin', 'address_line1', 'address_line2',
        'city', 'state', 'pincode', 'country', 'is_default',
    ];

    protected $casts = ['is_default' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Order me copy karne ke liye (orders.billing_address / shipping_address JSON)
    public function toOrderArray()
    {
        return $this->only(['name', 'phone', 'company', 'address_line1', 'address_line2', 'city', 'state', 'pincode', 'country']);
    }
}
