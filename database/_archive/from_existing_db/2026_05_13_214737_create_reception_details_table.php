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
        Schema::create('reception_details', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('reception_id')->index('idx_recdet_reception');
            $table->integer('product_id')->index('idx_recdet_product');
            $table->integer('quantity');
            $table->decimal('purchase_price', 10);

            $table->index(['product_id', 'reception_id'], 'idx_recdet_product_reception');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reception_details');
    }
};
