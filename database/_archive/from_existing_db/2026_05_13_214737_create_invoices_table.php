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
        Schema::create('invoices', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('sale_id')->unique('idx_invoices_sale');
            $table->string('type', 20)->index('idx_invoices_type');
            $table->string('serial_number', 30)->unique('idx_invoices_serial');
            $table->timestamp('generated_at')->useCurrent();
            $table->boolean('printed')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
