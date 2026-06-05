<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeIndicatorUnitIdToCgcfieldUnitGroupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_cgcfield_unit_group', function (Blueprint $table) {
            $table->integer('indicator_unit_id')->unsigned()->nullable()->change();
            $table->string('unit_show_type', 60)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_cgcfield_unit_group', function (Blueprint $table) {
            $table->integer('indicator_unit_id')->unsigned()->change();
            $table->string('unit_show_type', 60)->change();
        });
    }
}
