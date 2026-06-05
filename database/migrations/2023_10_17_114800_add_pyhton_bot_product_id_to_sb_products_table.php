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
        Schema::table('api_sb_products', function (Blueprint $table) {
            $table->unsignedBigInteger('python_bot_product_id')->nullable();
            $table->foreign('python_bot_product_id')->references('id')->on('api_python_bot_products');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_sb_products', function (Blueprint $table) {
            $table->dropForeign('wp_api_sb_products_python_bot_product_id_foreign');
            $table->dropColumn('python_bot_product_id');
        });
    }

};
