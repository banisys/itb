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
        Schema::table('api_python_bot_selector_results', function (Blueprint $table) {
            $table->dropForeign('wp_api_python_bot_selector_results_site_link_id_foreign');
            $table->dropColumn('site_link_id');

            $table->unsignedBigInteger('python_bot_product_id')->nullable();
            $table->foreign('python_bot_product_id')->references('id')->on('api_python_bot_products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_python_bot_selector_results', function (Blueprint $table) {
            $table->unsignedBigInteger('site_link_id');
            $table->foreign('site_link_id')->references('id')->on('api_python_bot_site_links')->onDelete('cascade');
            $table->dropForeign('wp_api_python_bot_selector_results_python_bot_product_id_foreign');
            $table->dropColumn('python_bot_product_id');
        });
    }
};
