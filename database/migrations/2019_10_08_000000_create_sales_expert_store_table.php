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
class CreateSalesExpertStoreTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_sales_expert_store', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('sales_expert_id')->nullable();
            $table->unsignedInteger('store_id');
            $table->unsignedTinyInteger('active')->default(1);

            $table->timestamps();

            $table->foreign('sales_expert_id')->references('id')->on('api_users');
            $table->foreign('store_id')->references('id')->on('api_users');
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
        Schema::dropIfExists('api_sales_expert_store');
    }

}
