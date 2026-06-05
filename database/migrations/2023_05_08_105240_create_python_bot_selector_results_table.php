<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePythonBotSelectorResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_python_bot_selector_results', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('selector_id');
            $table->foreign('selector_id')->references('id')->on('api_python_bot_selectors')->onDelete('cascade');
            $table->unsignedBigInteger('site_link_id');
            $table->foreign('site_link_id')->references('id')->on('api_python_bot_site_links')->onDelete('cascade');
            $table->text('value')->nullable();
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
        Schema::dropIfExists('api_python_bot_selector_results');
    }
}
