<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUrlMetasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_url_metas', function (Blueprint $table) {
            $table->increments('id');

            $table->string('url', 500)->unique();
            $table->unsignedInteger('category_id')->nullable();
            $table->unsignedInteger('brand_id')->nullable();
            $table->unsignedInteger('guaranty_id')->nullable();
            $table->string('type', 8);                 // prices, products
            $table->string('page_title')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('meta_description', 350)->nullable();
            $table->longText('description_top')->nullable();
            $table->longText('description_bottom')->nullable();

            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('api_categories');
            $table->foreign('brand_id')->references('id')->on('api_brands');
            $table->foreign('guaranty_id')->references('id')->on('api_guaranties');


            // Index
            $table->index('url');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_url_metas');
    }

}
