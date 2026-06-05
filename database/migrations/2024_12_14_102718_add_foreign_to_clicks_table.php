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
        Schema::table('api_clicks', function (Blueprint $table) {
            $table->unsignedInteger('product_id')->change();
            $table->foreign('product_id')->references('id')->on('api_products');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_clicks', function (Blueprint $table) {
            $table->dropForeign('wp_api_clicks_product_id_foreign');
        });
    }
};
