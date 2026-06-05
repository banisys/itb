<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProsAndConsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_pros_and_cons', function (Blueprint $table) {
            $table->increments('id');
            $table->string('reason',191);
            $table->string('type',4);//pros cons
            $table->integer('product_id')->unsigned();
            $table->foreign('product_id')->references('id')->on('api_products');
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
        Schema::dropIfExists('api_pros_and_cons');
    }
}
