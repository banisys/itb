<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBehaviorSearchTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_behavior_search', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigInteger('search_id')->unsigned();
            $table->foreign('search_id')->references('id')->on('api_searches')->onDelete('cascade')->onUpdate('cascade');
            $table->bigInteger('behavior_id')->unsigned();
            $table->foreign('behavior_id')->references('id')->on('api_behaviors')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_behavior_search');
    }
}
