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
        Schema::create('api_crawler_bots', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('seller_id');
            $table->foreign('seller_id')->references('id')->on('api_sellers');
            $table->text('params')->comment('category_selector, product_selectors, pagination_pattern, currency, is_csr');
            $table->string('status')->default('u')->comment('u:unstarted, p:pending, f:finished');
            $table->boolean('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_crawler_bots');
    }
};
