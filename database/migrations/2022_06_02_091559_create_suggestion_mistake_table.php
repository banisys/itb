<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSuggestionMistakeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_suggestion_mistake', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigInteger('suggestion_id')->unsigned()->nullable();
            $table->foreign('suggestion_id')->references('id')->on('api_searches')->onDelete('cascade')->onUpdate('cascade');
            $table->bigInteger('mistake_id')->unsigned()->nullable();
            $table->foreign('mistake_id')->references('id')->on('api_searches')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_suggestion_mistake');
    }
}
