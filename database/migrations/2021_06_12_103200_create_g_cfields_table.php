<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class CreateGCfieldsTable
 */
class CreateGCfieldsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_g_cfields', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('category_id');
            $table->string('label');
            $table->string('name');
            $table->unsignedInteger('ordering')->default(0);
            $table->timestamps();

            // index
            $table->index('label');
            $table->index('name');
            $table->index('ordering');

            // foreign
            $table->foreign('category_id')->references('id')->on('api_categories');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_g_cfields');
    }



}
