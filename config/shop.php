<?php

/*
| Store ki settings. Asli values .env me daalo (keys kabhi code me mat likho).
*/
return [

    // Shipping charge (₹). free_shipping_above se zyada ke order pe shipping free. 0 = hamesha free
    'shipping_charge' => (float) env('SHIPPING_CHARGE', 0),
    'free_shipping_above' => (float) env('FREE_SHIPPING_ABOVE', 0),

    // Cash on Delivery dikhana hai ya nahi
    'cod_enabled' => (bool) env('COD_ENABLED', true),

    // Order number ka prefix: ORD-20261211-0001
    'order_prefix' => env('ORDER_PREFIX', 'ORD'),

    'razorpay' => [
        'key_id' => env('RAZORPAY_KEY_ID'),
        'key_secret' => env('RAZORPAY_KEY_SECRET'),
        'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET'),
    ],

    'shiprocket' => [
        'email' => env('SHIPROCKET_EMAIL'),        // Shiprocket "API user" ka email
        'password' => env('SHIPROCKET_PASSWORD'),
        'pickup_location' => env('SHIPROCKET_PICKUP_LOCATION', 'Primary'), // Shiprocket panel me pickup address ka naam
        'pickup_pincode' => env('SHIPROCKET_PICKUP_PINCODE'),
        // Product me weight/size na ho to ye maan lo (kg / cm)
        'default_weight' => (float) env('SHIPROCKET_DEFAULT_WEIGHT', 0.5),
        'default_length' => (float) env('SHIPROCKET_DEFAULT_LENGTH', 20),
        'default_breadth' => (float) env('SHIPROCKET_DEFAULT_BREADTH', 15),
        'default_height' => (float) env('SHIPROCKET_DEFAULT_HEIGHT', 10),
    ],
];
