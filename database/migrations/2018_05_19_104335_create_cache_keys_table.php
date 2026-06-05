<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCacheKeysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_cache_keys', function (Blueprint $table) {
            $table->increments('id');
            $table->string('key')->unique();
            $table->string('type', 20); // page, module
            $table->unsignedInteger('page_id')->nullable();
            $table->foreign('page_id')->references('id')->on('api_pages');

            // Index
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_cache_keys');
    }
}
