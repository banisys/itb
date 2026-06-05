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
        Schema::create('api_python_bot_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('site_link_id');
            $table->foreign('site_link_id')->references('id')->on('api_python_bot_site_links');
            $table->unsignedInteger('product_id')->nullable();
            $table->foreign('product_id')->references('id')->on('api_products');
            $table->unsignedInteger('operator_id')->nullable();
            $table->foreign('operator_id')->references('id')->on('api_users');
            $table->string('status',1)->default('u'); // p => publish , u => unpublish
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_python_bot_products');
    }
};
