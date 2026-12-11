<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Website ki settings: key => value (logo, phone, address, social links...)
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // CMS pages: About Us, Privacy Policy, Terms... (admin se edit)
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('content')->nullable();
            $table->string('image')->nullable();          // banner image (optional)
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->boolean('show_in_footer')->default(1);
            $table->boolean('status')->default(1);
            $table->timestamps();
        });

        // Contact form / bulk enquiry
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 20)->nullable();
            $table->string('subject')->nullable();
            $table->text('message');
            $table->string('ip', 45)->nullable();
            $table->boolean('is_read')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'product_id']);
        });

        // Shuru ke pages (admin baad me text badal sakta hai)
        $now = now();
        DB::table('pages')->insert([
            ['title' => 'About Us', 'slug' => 'about-us', 'content' => '<h3>Our Story</h3><p>Apni company ke baare me yahan likhein (Admin &gt; Pages se).</p>', 'show_in_footer' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Privacy Policy', 'slug' => 'privacy-policy', 'content' => '<p>Privacy policy yahan likhein (Admin &gt; Pages se).</p>', 'show_in_footer' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Terms & Conditions', 'slug' => 'terms-conditions', 'content' => '<p>Terms &amp; conditions yahan likhein (Admin &gt; Pages se).</p>', 'show_in_footer' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Shipping Policy', 'slug' => 'shipping-policy', 'content' => '<p>Shipping policy yahan likhein (Admin &gt; Pages se).</p>', 'show_in_footer' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Return & Refund Policy', 'slug' => 'return-refund-policy', 'content' => '<p>Return &amp; refund policy yahan likhein (Admin &gt; Pages se).</p>', 'show_in_footer' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('settings');
    }
};
