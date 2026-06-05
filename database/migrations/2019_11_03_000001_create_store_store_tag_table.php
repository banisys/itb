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
class CreateStoreStoreTagTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_store_store_tag', function (Blueprint $table) {
            $table->unsignedInteger('store_id');
            $table->unsignedInteger('store_tag_id');

            $table->foreign('store_id')->references('id')->on('api_users');
            $table->foreign('store_tag_id')->references('id')->on('api_store_tags');
            $table->index(['store_id', 'store_tag_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_store_store_tag');
    }

}
