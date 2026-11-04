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
        // Products table
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->longText('img')->nullable(); // image number or base64 / path
            $table->json('images')->nullable(); // gallery of images
            $table->integer('price')->default(10000);
            $table->text('detail')->nullable();
            $table->string('weight')->nullable()->default('400g');
            $table->string('dimension')->nullable()->default('10cm x 5cm');
            $table->string('color')->nullable();
            $table->string('appearance')->nullable();
            $table->string('material')->nullable();
            $table->json('colors')->nullable(); // list of available colors
            $table->json('stocks')->nullable(); // per-color stocks object
            $table->json('solds')->nullable(); // per-color solds object
            $table->string('category')->default('Keramik');
            $table->timestamps();
        });

        // Orders table
        Schema::create('orders', function (Blueprint $table) {
            $table->string('id')->primary(); // e.g. ORD-MXXXX
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('email')->nullable();
            $table->string('contact')->nullable();
            $table->string('phone')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->string('postal')->nullable();
            $table->text('shipping_note')->nullable();
            $table->string('shipping_method')->default('standard');
            $table->integer('shipping_cost')->default(0);
            $table->string('payment_method')->default('Credit Card');
            $table->string('card_last')->nullable();
            $table->boolean('billing_same')->default(true);
            $table->string('vat')->nullable();
            $table->string('pec')->nullable();
            $table->string('status')->default('Paid'); // 'Pending', 'Paid', 'Shipped', 'Delivered', 'Cancelled'
            $table->json('items'); // [{id, name, img, price, qty, color, sub}]
            $table->integer('subtotal')->default(0);
            $table->integer('total')->default(0);
            $table->timestamps();
        });

        // Reviews table
        Schema::create('reviews', function (Blueprint $table) {
            $table->string('id')->primary(); // e.g. rev-xxxx
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('email')->nullable();
            $table->integer('rating')->default(5);
            $table->text('text');
            $table->timestamp('date')->nullable();
            $table->timestamps();
        });

        // Photobooth bookings table
        Schema::create('photobooth_bookings', function (Blueprint $table) {
            $table->string('id')->primary(); // e.g. PB-XXXX
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('date')->nullable();
            $table->string('time')->nullable();
            $table->string('package')->default('Photobooth Session');
            $table->string('status')->default('pending'); // 'pending', 'confirmed', 'completed', 'cancelled'
            $table->text('notes')->nullable();
            $table->longText('photo_strip_url')->nullable();
            $table->timestamps();
        });

        // Wishlists table
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('email');
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->timestamps();
        });

        // Stickers table
        Schema::create('stickers', function (Blueprint $table) {
            $table->string('id')->primary(); // e.g. stk-xxxx
            $table->string('name');
            $table->longText('url');
            $table->timestamps();
        });

        // Frames table
        Schema::create('frames', function (Blueprint $table) {
            $table->string('id')->primary(); // e.g. frm-xxxx
            $table->string('name');
            $table->string('theme')->nullable();
            $table->string('layout')->nullable();
            $table->longText('url');
            $table->timestamps();
        });

        // E-Wallet table (dummy admin wallet)
        Schema::create('ewallets', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('balance')->default(0);
            $table->json('transactions')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ewallets');
        Schema::dropIfExists('frames');
        Schema::dropIfExists('stickers');
        Schema::dropIfExists('wishlists');
        Schema::dropIfExists('photobooth_bookings');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
    }
};
