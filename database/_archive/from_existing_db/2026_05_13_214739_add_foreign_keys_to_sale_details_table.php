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
        Schema::table('sale_details', function (Blueprint $table) {
            $table->foreign(['product_id'], 'fk_saledet_product')->references(['id'])->on('products')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['sale_id'], 'fk_saledet_sale')->references(['id'])->on('sales')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sale_details', function (Blueprint $table) {
            $table->dropForeign('fk_saledet_product');
            $table->dropForeign('fk_saledet_sale');
        });
    }
};
