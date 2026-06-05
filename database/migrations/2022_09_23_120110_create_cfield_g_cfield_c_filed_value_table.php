<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCfieldGCfieldCfiledValueTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_cfield_g_cfield_cfiled_value', function (Blueprint $table) {
            $table->integer('c_field_value_id')->unsigned();
            $table->integer('cfield_g_cfield_id')->unsigned();
            $table->foreign('c_field_value_id')->references('id')->on('api_c_field_values')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('cfield_g_cfield_id')->references('id')->on('api_cfield_g_cfield')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_cfield_g_cfield_cfiled_value');
    }
}
