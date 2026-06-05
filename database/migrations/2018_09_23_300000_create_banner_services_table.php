<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBannerServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_banner_services', function (Blueprint $table) {
            // Structure
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->string('title', 191)->nullable();
            $table->unsignedInteger('module_id');
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->timestamps();


            // Index
            $table->foreign('user_id')->references('id')->on('api_users');
            $table->foreign('module_id')->references('id')->on('api_modules');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_banner_services');
    }
}
