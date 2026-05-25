<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->unsignedInteger('id')->autoIncrement()->primary();
            $table->unsignedInteger('sale_id')->unique();
            $table->string('type', 20);
            $table->string('serial_number', 30)->unique();
            $table->timestamp('generated_at')->useCurrent();
            $table->boolean('printed')->default(false);

            $table->foreign('sale_id')->references('id')->on('sales')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
