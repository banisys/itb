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
class CreateCrmRecentlyTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_crm_recently', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('store_id');
            $table->unsignedInteger('admin_id');

            $table->timestamps();

            $table->foreign('store_id')->references('id')->on('api_users');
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
        Schema::dropIfExists('api_crm_recently');
    }

}
