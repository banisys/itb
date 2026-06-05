<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUnitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_units', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 191);
            $table->string('symbol', 60);
            $table->boolean('indicator')->default(0);
            $table->decimal('factor',64,15)->unsigned()->default(1);
            $table->integer('unit_group_id')->unsigned();
            $table->foreign('unit_group_id')->references('id')->on('api_unit_groups')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('api_units');
    }
}
