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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('product_id')->index('idx_stockmov_product');
            $table->integer('user_id')->index('idx_stockmov_user');
            $table->string('type', 5);
            $table->integer('quantity');
            $table->string('reference_type', 20)->index('idx_stockmov_reftype');
            $table->integer('reference_id')->nullable();
            $table->timestamp('date')->useCurrent();
            $table->text('notes')->nullable();

            $table->index(['type', 'date', 'product_id'], 'idx_stockmov_out_date');
            $table->index(['product_id', 'type'], 'idx_stockmov_product_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
