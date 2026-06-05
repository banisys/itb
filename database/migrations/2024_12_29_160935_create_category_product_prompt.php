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
        Schema::create('api_category_product_prompt', function (Blueprint $table) {

            $table->unsignedInteger('category_id');
            $table->foreign('category_id')->references('id')->on('api_categories');

            $table->unsignedBigInteger('product_prompt_id');
            $table->foreign('product_prompt_id')->references('id')->on('api_product_prompts');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_category_product_prompt');
    }
};
