<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('api_site_products', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('id')->on('api_users');
            $table->unsignedInteger('site_link_id');
            $table->foreign('site_link_id')->references('id')->on('api_site_links');
            $table->unsignedInteger('product_id');
            $table->foreign('product_id')->references('id')->on('api_products');
            $table->boolean('select')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_site_products', function (Blueprint $table) {
            $table->dropForeign(['site_link_id']);
            $table->dropForeign(['product_id']);
            $table->dropForeign(['user_id']);
        });
        Schema::dropIfExists('api_site_products');
    }
};
