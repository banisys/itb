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
        Schema::create('api_crawler_bot_request', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('bot_id');
            $table->foreign('bot_id')->references('id')
                ->on('api_sb_bots');
            $table->bigInteger('request_id')->comment('get from python crawler api result');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_crawler_bot_request');
    }
};
