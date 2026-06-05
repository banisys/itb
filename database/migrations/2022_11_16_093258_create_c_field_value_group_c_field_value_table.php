<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCFieldValueGroupCFieldValueTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_c_field_value_group_c_field_value', function (Blueprint $table) {
            $table->integer('c_field_value_id')->unsigned();
            $table->integer('c_field_value_group_id')->unsigned();
            $table->foreign('c_field_value_id','c_f_v_i')->references('id')->on('api_c_field_values');//No delete or update dependencies
            $table->foreign('c_field_value_group_id','c_f_v_g_i')->references('id')->on('api_c_field_value_groups');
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
        Schema::dropIfExists('api_c_field_value_group_c_field_value');
    }
}
