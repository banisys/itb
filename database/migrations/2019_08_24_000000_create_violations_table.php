<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViolationsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_violations', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('price_id');
            $table->tinyInteger('notify')->default(0);
            $table->tinyInteger('num')->default(1);
            $table->bigInteger('amount');
            $table->timestamps();

            $table->foreign('price_id')->references('id')->on('api_prices');
            $table->index('notify');
            $table->index('num');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_violations');
    }

}
