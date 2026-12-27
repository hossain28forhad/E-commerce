<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('sku', 100)->unique();

            // Variation attributes
            $table->string('size', 50)->nullable();
            $table->string('color', 50)->nullable();

            // Variation-specific pricing
            $table->decimal('price', 12, 2)->nullable();
            $table->decimal('discount_price', 12, 2)->nullable();

            // Variation inventory
            $table->unsignedInteger('stock_quantity')->default(0);

            // Optional variation image
            $table->string('image')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['product_id', 'is_active']);
            $table->index(['size', 'color']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variations');
    }
};
