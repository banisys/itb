<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_products', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('category_id');
            $table->unsignedInteger('brand_id');

            $table->string('name');
            $table->string('title')->nullable();

            $table->string('page_title')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('meta_description', 350)->nullable();
            $table->longText('description')->nullable();

            $table->string('pics_page_title')->nullable();
            $table->string('pics_meta_keywords')->nullable();
            $table->string('pics_meta_description', 500)->nullable();
            $table->longText('pics_description')->nullable();

            $table->string('status', 1)->default('u'); // p, u, a, t
            $table->bigInteger('clicks')->default(0);
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('api_categories');
            $table->foreign('brand_id')->references('id')->on('api_brands');


            // Index
            $table->index('status');
            $table->index('name');
            $table->index('title');
            $table->index('clicks');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_products');
    }
}
