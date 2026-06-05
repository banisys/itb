<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCgcfieldUnitGroupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_cgcfield_unit_group', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('unit_group_id')->unsigned();
            $table->integer('cfield_g_cfield_id')->unsigned();
            $table->integer('indicator_unit_id')->unsigned();
            $table->string('unit_show_type', 60); //range check_desc check_asc multiple(here)
            $table->string('unit_zero_equal', 60)->nullable(); //range check_desc check_asc
            $table->boolean('unit_with_space')->default(0);
            $table->foreign('indicator_unit_id')->references('id')->on('api_units')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('cfield_g_cfield_id')->references('id')->on('api_cfield_g_cfield')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('api_cgcfield_unit_group');
    }
}
