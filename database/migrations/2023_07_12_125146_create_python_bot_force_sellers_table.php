<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('api_python_bot_force_sellers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('seller_id');
            $table->foreign('seller_id')->references('id')->on('api_sellers')->onDelete('cascade');
            $table->smallInteger('priority')->default(0);
            $table->string('status',1)->default('u'); // p => publish , u => unpublish
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_python_bot_force_sellers');
    }
};
