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
        Schema::create('api_category_crawl_resource', function (Blueprint $table) {

            $table->unsignedInteger('category_id');
            $table->foreign('category_id')->references('id')->on('api_categories');

            $table->unsignedBigInteger('crawl_resource_id');
            $table->foreign('crawl_resource_id')->references('id')->on('api_crawl_resources');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_category_crawl_resource');
    }
};
