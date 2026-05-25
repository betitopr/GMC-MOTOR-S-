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
        Schema::table('reception_details', function (Blueprint $table) {
            $table->foreign(['product_id'], 'fk_recdet_product')->references(['id'])->on('products')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['reception_id'], 'fk_recdet_reception')->references(['id'])->on('receptions')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reception_details', function (Blueprint $table) {
            $table->dropForeign('fk_recdet_product');
            $table->dropForeign('fk_recdet_reception');
        });
    }
};
