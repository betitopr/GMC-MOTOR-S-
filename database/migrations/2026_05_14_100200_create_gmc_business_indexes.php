<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->index('category_id', 'idx_products_category');
            $table->index(['stock', 'stock_min'], 'idx_products_stock_alert');
        });

        Schema::table('sale_details', function (Blueprint $table) {
            $table->index('sale_id', 'idx_saledet_sale');
            $table->index('product_id', 'idx_saledet_product');
            $table->index(['product_id', 'quantity', 'subtotal'], 'idx_saledet_product_qty_sub');
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->index(['date', 'type', 'total'], 'idx_sales_date_type');
            $table->index('type', 'idx_sales_type');
            $table->index('user_id', 'idx_sales_user');
        });

        Schema::table('stock_movements', function (Blueprint $table) {
            $table->index(['type', 'date', 'product_id'], 'idx_stockmov_out_date');
            $table->index(['product_id', 'type'], 'idx_stockmov_product_type');
            $table->index('reference_type', 'idx_stockmov_reftype');
        });

        Schema::table('receptions', function (Blueprint $table) {
            $table->index('date', 'idx_receptions_date');
            $table->index('supplier_id', 'idx_receptions_supplier');
        });

        Schema::table('reception_details', function (Blueprint $table) {
            $table->index(['product_id', 'reception_id'], 'idx_recdet_product_reception');
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->index('type', 'idx_invoices_type');
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropIndex('idx_invoices_type');
        });

        Schema::table('reception_details', function (Blueprint $table) {
            $table->dropIndex('idx_recdet_product_reception');
        });

        Schema::table('receptions', function (Blueprint $table) {
            $table->dropIndex('idx_receptions_date');
            $table->dropIndex('idx_receptions_supplier');
        });

        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropIndex('idx_stockmov_out_date');
            $table->dropIndex('idx_stockmov_product_type');
            $table->dropIndex('idx_stockmov_reftype');
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->dropIndex('idx_sales_date_type');
            $table->dropIndex('idx_sales_type');
            $table->dropIndex('idx_sales_user');
        });

        Schema::table('sale_details', function (Blueprint $table) {
            $table->dropIndex('idx_saledet_sale');
            $table->dropIndex('idx_saledet_product');
            $table->dropIndex('idx_saledet_product_qty_sub');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('idx_products_category');
            $table->dropIndex('idx_products_stock_alert');
        });
    }
};
