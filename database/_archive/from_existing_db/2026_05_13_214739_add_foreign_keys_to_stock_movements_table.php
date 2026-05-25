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
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->foreign(['product_id'], 'fk_stockmov_product')->references(['id'])->on('products')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['user_id'], 'fk_stockmov_user')->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropForeign('fk_stockmov_product');
            $table->dropForeign('fk_stockmov_user');
        });
    }
};
