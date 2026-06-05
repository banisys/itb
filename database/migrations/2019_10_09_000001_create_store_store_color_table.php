<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 *
 * Class CreateSalesExpertStoreTable
 * Intermediate tables for keep sales experts stores
 *
 */
class CreateStoreStoreColorTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_store_store_color', function (Blueprint $table) {
            $table->unsignedInteger('store_id');
            $table->unsignedInteger('store_color_id');

            $table->foreign('store_id')->references('id')->on('api_users');
            $table->foreign('store_color_id')->references('id')->on('api_store_colors');
            $table->index(['store_id', 'store_color_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_store_store_color');
    }

}
