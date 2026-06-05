<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexToApiPriceCrawlErrorLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_price_crawl_error_logs', function (Blueprint $table) {
            $table->dropForeign('wp_api_price_crawl_error_logs_price_id_foreign');
            $table->foreign('price_id')
                ->references('id')->on('api_prices')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_price_crawl_error_logs', function (Blueprint $table) {
            $table->dropForeign('wp_api_price_crawl_error_logs_price_id_foreign');
            $table->foreign('price_id')
                ->references('id')->on('api_prices');
        });
    }
}
