<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePriceCrawlErrorLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_price_crawl_error_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('price_id')->nullable();
            $table->foreign('price_id')->references('id')->on('api_prices');
            $table->integer('error_code');
            $table->string('error_message');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_price_crawl_error_logs');
    }
}
