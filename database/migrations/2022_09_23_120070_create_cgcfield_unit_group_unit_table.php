<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCgcfieldUnitGroupUnitTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_cgcfield_unit_group_unit', function (Blueprint $table) {
            $table->integer('unit_id')->unsigned();
            $table->foreign('unit_id')->references('id')->on('api_units')->onDelete('cascade')->onUpdate('cascade');
            $table->integer('cgcfield_unit_group_id')->unsigned();
            $table->foreign('cgcfield_unit_group_id')->references('id')->on('api_cgcfield_unit_group')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_cgcfield_unit_group_unit');
    }
}
