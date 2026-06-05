<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCgcfieldUnitGroupRangesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_cgcfield_unit_group_ranges', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('ordering')->default(1);
            $table->decimal('min', 64, 15)->unsigned()->nullable();
            $table->decimal('max', 64, 15)->unsigned()->nullable();
            $table->integer('cgcfield_unit_group_id')->unsigned();
            $table->foreign('cgcfield_unit_group_id')->references('id')->on('api_cgcfield_unit_group')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('api_cgcfield_unit_group_ranges');
    }
}
