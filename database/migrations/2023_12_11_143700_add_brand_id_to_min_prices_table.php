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
        Schema::table('api_min_prices', function (Blueprint $table) {
            $table->unique('product_id');
            $table->unsignedInteger('brand_id')->after('category_id')->nullable();
            $table->index('brand_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_min_prices', function (Blueprint $table) {
            $table->dropIndex('wp_api_min_prices_brand_id_index');
            $table->dropColumn('brand_id');
            $table->dropUnique('wp_api_min_prices_product_id_unique');
        });
    }
};
