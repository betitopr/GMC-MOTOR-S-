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
        Schema::create('products', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('category_id')->index('idx_products_category');
            $table->string('name', 200);
            $table->text('description')->nullable();
            $table->string('barcode', 100)->nullable()->unique('barcode');
            $table->string('unit_type', 20);
            $table->decimal('purchase_price', 10);
            $table->decimal('sale_price', 10);
            $table->integer('stock')->default(0);
            $table->integer('stock_min')->default(5);
            $table->timestamp('created_at')->nullable()->useCurrent();

            $table->unique(['barcode'], 'idx_products_barcode');
            $table->index(['stock', 'stock_min'], 'idx_products_stock_alert');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
