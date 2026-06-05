<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSellersProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_sellers_products', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('product_id')->nullable();
            $table->unsignedInteger('admin_id')->nullable();
            $table->string('name')->nullable();
            $table->string('url', 500)->unique();
            $table->string('admin_note', 500)->nullable();
            $table->tinyInteger('processing')->default(0);
            $table->integer('attempts')->default(0);

            // created, readed, selected, rejected, connected, priced, approved, crawled, assigned, completed
            $table->string('status', 10)->default('created');

            $table->timestamps();

            // Index
            $table->foreign('user_id')->references('id')->on('api_users');
            $table->foreign('product_id')->references('id')->on('api_products');
            $table->foreign('admin_id')->references('id')->on('api_users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_sellers_products');
    }
}
