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
        Schema::table('api_orders', function (Blueprint $table) {
            $table->integer('final_amount')->default(0);
            $table->integer('discount_amount')->default(0);
            $table->unsignedInteger('discount_code_id')->nullable();
            $table->foreign('discount_code_id')->references('id')->on('api_discount_codes')->onDelete('set null');
            $table->integer('tax_amount')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_orders', function (Blueprint $table) {
            $table->dropForeign(['discount_code_id']);
            $table->dropColumn('final_amount');
            $table->dropColumn('discount_amount');
            $table->dropColumn('discount_code_id');
            $table->dropColumn('tax_amount');
        });
    }
};
