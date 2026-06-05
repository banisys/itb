<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProductsTempTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_products_temp', function (Blueprint $table) {
            $table->increments('id');

            $table->string('name');
            $table->string('title')->nullable();

            $table->longText('description')->nullable();

            // Index
            $table->index('name');
            $table->index('title');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_products_temp');
    }

}
