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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('order_number');
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->string('company_name')->nullable();
            $table->enum('design_options', ['Have a Design', 'Need a Design']); // Replace with actual options
            $table->text('design_details')->nullable();
            $table->string('image')->nullable();
            $table->string('color_code')->nullable();
            $table->string('preferred_finish')->nullable();
            $table->boolean('logo_included')->default(false);
            $table->string('logo')->nullable();
            $table->string('brand_text')->nullable();
            $table->string('design_placement')->nullable();
            $table->string('item_type');
            $table->string('material');
            $table->string('accessories')->nullable();
            $table->string('size');
            $table->string('thickness_in_micron')->nullable();
            $table->boolean('label')->default(false);
            $table->integer('quantity');
            $table->boolean('reoccurring')->default(false);
            $table->string('shipping_user_f_name')->nullable();
            $table->string('shipping_user_l_name')->nullable();
            $table->string('shipping_phone')->nullable();
            $table->string('shipping_email')->nullable();
            $table->string('shipping_company_name')->nullable();
            $table->string('country');
            $table->string('city');
            $table->string('state');
            $table->string('zip');
            $table->enum('status', ['pending','paid','confirmed','processing','shipped','completed','delivered','canceled'])->default('pending'); // Replace with actual statuses
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
