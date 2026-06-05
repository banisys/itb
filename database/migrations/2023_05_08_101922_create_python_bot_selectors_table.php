<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePythonBotSelectorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_python_bot_selectors', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('bot_id')->nullable();
            $table->foreign('bot_id')->references('id')->on('api_python_bots')->onDelete('cascade');
            $table->unsignedInteger('selector_type_id')->nullable();
            $table->foreign('selector_type_id')->references('id')->on('api_python_bot_selector_types')->onDelete('cascade');
            $table->string('xpath')->nullable();
            $table->string('selector')->nullable();
            $table->string('attr')->nullable();
            $table->string('json_data_key')->nullable();
            $table->string('status',1)->default('u'); // p => publish , u => unpublish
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
        Schema::dropIfExists('api_python_bot_selectors');
    }
}
