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
        Schema::create('sales', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_id')->index('idx_sales_user');
            $table->timestamp('date')->useCurrent();
            $table->decimal('total', 10);
            $table->string('type', 20)->index('idx_sales_type');
            $table->string('payment_method', 20);
            $table->string('customer_name', 150)->nullable();
            $table->string('customer_document', 20)->nullable();

            $table->index(['date', 'type', 'total'], 'idx_sales_date_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
