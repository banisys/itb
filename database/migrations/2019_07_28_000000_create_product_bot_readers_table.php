<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProductBotReadersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_product_bot_readers', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->unique();
            $table->string('name_selector')->nullable();
            $table->string('title_selector')->nullable();
            $table->string('cfields_name_selector')->nullable();
            $table->string('cfields_value_selector')->nullable();
            $table->string('images_selector')->nullable();
            $table->string('images_attr')->nullable();
            $table->string('description_selector')->nullable();
            $table->longText('products_list_link');
            $table->string('products_list_link_type', 7); // sitemap, feed, html, upload
            $table->string('status', 10)->default('created'); // created, crawled
            $table->tinyInteger('active')->default(0); // 0, 1
            $table->timestamps();


            // Index
            $table->foreign('user_id')->references('id')->on('api_users');
            $table->index('products_list_link_type');
            $table->index('status');
            $table->index('active');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_product_bot_readers');
    }
}
