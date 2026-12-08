<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();                 // e.g. OFF10
            $table->enum('type', ['fixed', 'percent']);        // fixed = ₹ off, percent = % off
            $table->decimal('value', 10, 2);                   // kitna discount
            $table->decimal('cart_value', 10, 2)->default(0);  // minimum cart amount
            $table->date('expiry_date');
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
