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
class CreateCrmFilesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_crm_files', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_city_id');
            $table->unsignedInteger('sales_expert_id');
            $table->unsignedInteger('store_id')->nullable();
            $table->string('store_name');
            $table->string('website')->nullable();
            $table->string('tel')->nullable();
            $table->string('fax')->nullable();
            $table->string('address', 300)->nullable();
            $table->string('activity_description', 5000)->nullable();
            $table->string('telegram')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('instagram')->nullable();
            $table->string('manager_name')->nullable();
            $table->string('manager_email')->nullable();
            $table->string('user_name');
            $table->string('user_email')->nullable();
            $table->string('user_mobile', 50)->nullable();
            $table->string('status', 2)->default('cr'); // cr:created, ap:approved, re:rejected, pm:pending-manager, pa:pending-admin

            $table->timestamps();

            $table->foreign('user_city_id')->references('id')->on('api_cities');
            $table->foreign('sales_expert_id')->references('id')->on('api_users');
            $table->foreign('store_id')->references('id')->on('api_users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_crm_files');
    }

}
