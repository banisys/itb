<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class CreateAnnouncesTable
 */
class CreateAnnouncesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_announces', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('product_id');
            $table->unsignedInteger('user_id');
            $table->timestamps();

            // Foreign
            $table->foreign('product_id', 'fnk_announces_product_id')->references('id')->on('api_products');
            $table->foreign('user_id', 'fnk_announces_user_id')->references('id')->on('api_users');

            // Index
            $table->index('product_id', 'idx_announces_product_id');
            $table->index('user_id', 'idx_announces_user_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_announces');
    }

}
