<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('order_number', 50)->unique();

            // Customer Information
            $table->string('customer_name', 150);
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->text('shipping_address');

            // Order Amounts
            $table->decimal('subtotal', 12, 2);
            $table->decimal('shipping_charge', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('total', 12, 2);

            // Payment Information
            $table->string('payment_method', 50)->default('cod');
            $table->string('payment_status', 30)->default('pending');

            // Order Status
            $table->string('order_status', 30)->default('pending');

            $table->text('customer_note')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'order_status']);
            $table->index('phone');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
