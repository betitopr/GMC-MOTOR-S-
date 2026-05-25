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
        Schema::create('sale_details', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('sale_id')->index('idx_saledet_sale');
            $table->integer('product_id')->index('idx_saledet_product');
            $table->integer('quantity');
            $table->decimal('unit_price', 10);
            $table->decimal('subtotal', 10);

            $table->index(['product_id', 'quantity', 'subtotal'], 'idx_saledet_product_qty_sub');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_details');
    }
};
