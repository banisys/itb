<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProductBotsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_product_bots', function (Blueprint $table) {
            // Structure
            $table->increments('id');
            $table->string('domain')->unique();
            $table->string('name_selector')->nullable();
            $table->string('title_selector')->nullable();
            $table->string('cfield_selector')->nullable();
            $table->boolean('utf8')->default(false);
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
        Schema::dropIfExists('api_product_bots');
    }
}
