<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUSES = [
        'pending' => 'Payment Pending',
        'placed' => 'Placed',
        'confirmed' => 'Confirmed',
        'shipped' => 'Shipped',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
        'payment_failed' => 'Payment Failed',
    ];

    protected $fillable = [
        'order_number', 'user_id', 'status', 'payment_method', 'payment_status',
        'razorpay_order_id', 'razorpay_payment_id', 'razorpay_signature',
        'subtotal', 'tax_amount', 'shipping_charge', 'total',
        'customer_email', 'customer_phone', 'gstin', 'billing_address', 'shipping_address', 'notes',
        'shiprocket_order_id', 'shiprocket_shipment_id', 'awb_code', 'courier_name',
        'tracking_status', 'tracking_data', 'shiprocket_error', 'paid_at', 'placed_at',
    ];

    protected $casts = [
        'billing_address' => 'array',
        'shipping_address' => 'array',
        'tracking_data' => 'array',
        'paid_at' => 'datetime',
        'placed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute()
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function getPaymentLabelAttribute()
    {
        return $this->payment_method === 'cod' ? 'Cash on Delivery' : 'Online (Razorpay)';
    }


    // Address ko ek line me (views ke liye)
    public static function formatAddress(?array $a)
    {
        if (! $a) {
            return '';
        }

        return collect([
            $a['company'] ?? null, $a['address_line1'] ?? null, $a['address_line2'] ?? null,
            trim(($a['city'] ?? '') . ', ' . ($a['state'] ?? '') . ' - ' . ($a['pincode'] ?? ''), ', -'),
            $a['country'] ?? null,
        ])->filter()->implode(', ');
    }
}
