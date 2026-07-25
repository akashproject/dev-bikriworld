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
            $table->uuid('uuid')->unique();
            $table->string('order_id')->unique();
            $table->enum('type', ['buy', 'sell']);
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate();
            $table->integer('amount');
            $table->integer('discount')->nullable();
            $table->integer('coupon_discount')->nullable();
            $table->foreignId('coupon_id')->nullable()->constrained('coupons')->cascadeOnUpdate();
            $table->integer('payment_id')->nullable();
            $table->string('payment_mode')->nullable();
            $table->string('payment_status')->nullable();
            $table->string('delivery_status')->nullable();
            $table->foreignId('address_id')->constrained('addresses')->cascadeOnUpdate();
            $table->enum('status', ['success','pending', 'failed'])->default('pending');
            $table->timestamps();
            $table->softDeletes();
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
