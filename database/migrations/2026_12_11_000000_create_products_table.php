<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Relations (category & brand ek-ek, color & size many-to-many pivot me)
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignId('brand_id')->nullable()->constrained('brands')->nullOnDelete();

            $table->string('name');
            $table->string('slug')->unique();
            $table->string('product_code')->nullable()->unique(); // import me isi se product match hota hai
            $table->string('admin_type')->nullable();
            $table->string('type')->nullable();

            $table->text('short_description')->nullable();
            $table->longText('specification')->nullable();
            $table->longText('description')->nullable();

            $table->unsignedInteger('in_stock')->default(0);       // stock quantity
            $table->unsignedInteger('min_order_qty')->default(1);

            $table->text('tags')->nullable();          // comma separated
            $table->text('upsells')->nullable();       // product codes, comma separated
            $table->text('cross_sells')->nullable();   // product codes, comma separated

            $table->decimal('base_price', 12, 2)->nullable();
            $table->decimal('mrp', 12, 2)->nullable();
            $table->decimal('sale_price', 12, 2)->nullable();
            $table->decimal('discount_off_percentage', 5, 2)->nullable();

            $table->string('product_weight')->nullable();
            $table->text('product_video')->nullable();
            $table->text('product_image')->nullable();       // URL(s) ya storage path, comma separated
            $table->text('pdf_datasheet_url')->nullable();
            $table->text('dropdown_options')->nullable();

            $table->string('meta_title')->nullable();
            $table->text('meta_keyword')->nullable();
            $table->text('meta_description')->nullable();

            $table->boolean('is_featured')->default(0);
            $table->boolean('is_bestseller')->default(0);
            $table->boolean('status')->default(1);

            $table->timestamps();

            // Filters me in columns pe zyada query hogi
            $table->index(['status', 'is_featured', 'is_bestseller']);
            $table->index('sale_price');
        });

        Schema::create('color_product', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('color_id')->constrained()->cascadeOnDelete();
            $table->primary(['product_id', 'color_id']);
        });

        Schema::create('product_size', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('size_id')->constrained()->cascadeOnDelete();
            $table->primary(['product_id', 'size_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_size');
        Schema::dropIfExists('color_product');
        Schema::dropIfExists('products');
    }
};
