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
        Schema::create('receptions', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('supplier_id')->index('idx_receptions_supplier');
            $table->integer('user_id')->index('idx_receptions_user');
            $table->timestamp('date')->useCurrent()->index('idx_receptions_date');
            $table->text('notes')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receptions');
    }
};
