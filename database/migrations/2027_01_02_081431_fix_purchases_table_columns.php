<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->decimal('total_amount', 12, 2)
                ->default(0)
                ->after('subtotal');

            $table->string('supplier_name')
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn('total_amount');

            $table->string('supplier_name')
                ->nullable(false)
                ->change();
        });
    }
};