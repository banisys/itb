<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePythonBotSiteLinksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_python_bot_site_links', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('link',200);
            $table->unsignedInteger('bot_id')->nullable();
            $table->foreign('bot_id')->references('id')->on('api_python_bots');
            $table->boolean('is_product')->default(0);
            $table->string('status',1)->default('u'); // p => publish , u => unpublish
            $table->boolean('check')->default(0);
            $table->boolean('processing')->default(false);
            $table->boolean('redirect')->default(false);
            $table->tinyInteger('attempts')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_python_bot_site_links');
    }
}
