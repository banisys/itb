<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class CreateFavoritesTable
 */
class CreateFavoritesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_favorites', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('product_id');
            $table->unsignedInteger('user_id');
            $table->timestamps();

            // Foreign
            $table->foreign('product_id', 'fnk_favorites_product_id')->references('id')->on('api_products');
            $table->foreign('user_id', 'fnk_favorites_user_id')->references('id')->on('api_users');

            // Index
            $table->index('product_id', 'idx_favorites_product_id');
            $table->index('user_id', 'idx_favorites_user_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_favorites');
    }

}
