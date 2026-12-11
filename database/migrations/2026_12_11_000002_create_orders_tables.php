<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // User ke saved addresses (checkout pe dobara type na karna pade)
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('phone', 20);
            $table->string('company')->nullable();
            $table->string('gstin', 20)->nullable();
            $table->string('address_line1');
            $table->string('address_line2')->nullable();
            $table->string('city');
            $table->string('state');
            $table->string('pincode', 10);
            $table->string('country')->default('India');
            $table->boolean('is_default')->default(0);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // pending (payment baaki) -> placed -> confirmed -> shipped -> delivered | cancelled | payment_failed
            $table->string('status')->default('pending')->index();
            $table->string('payment_method');                 // razorpay | cod
            $table->string('payment_status')->default('pending'); // pending | paid | failed | refunded

            $table->string('razorpay_order_id')->nullable()->index();
            $table->string('razorpay_payment_id')->nullable();
            $table->string('razorpay_signature')->nullable();

            $table->decimal('subtotal', 12, 2);        // GST ke bina
            $table->decimal('tax_amount', 12, 2);      // GST
            $table->decimal('shipping_charge', 12, 2)->default(0);
            $table->decimal('total', 12, 2);           // jo customer dega

            $table->string('customer_email');
            $table->string('customer_phone', 20);
            $table->string('gstin', 20)->nullable();
            $table->json('billing_address');
            $table->json('shipping_address');
            $table->text('notes')->nullable();

            // Shiprocket
            $table->string('shiprocket_order_id')->nullable();
            $table->string('shiprocket_shipment_id')->nullable();
            $table->string('awb_code')->nullable();
            $table->string('courier_name')->nullable();
            $table->string('tracking_status')->nullable();
            $table->json('tracking_data')->nullable();
            $table->text('shiprocket_error')->nullable();

            $table->timestamp('paid_at')->nullable();
            $table->timestamp('placed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            // Order ke time ki copy: baad me product badle/delete ho to bhi order sahi dikhe
            $table->string('product_name');
            $table->string('product_code')->nullable();
            $table->text('product_image')->nullable();
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 12, 2);        // GST ke saath
            $table->decimal('unit_price_excl', 12, 2);   // GST ke bina
            $table->decimal('tax_amount', 12, 2);        // poori line ka GST
            $table->decimal('total', 12, 2);             // unit_price x quantity
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('addresses');
    }
};
