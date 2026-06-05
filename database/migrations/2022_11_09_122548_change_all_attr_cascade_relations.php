<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeAllAttrCascadeRelations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_units', function (Blueprint $table) {
            $table->dropForeign('wp_api_units_unit_group_id_foreign');
            /*******/
            $table->foreign('unit_group_id')->references('id')->on('api_unit_groups');
        });
        Schema::table('api_cfield_product', function (Blueprint $table) {
            $table->dropForeign('wp_api_cfield_product_unit_id_foreign');
            /*******/
            $table->foreign('unit_id')->references('id')->on('api_units');
        });
        Schema::table('api_cgcfield_unit_group', function (Blueprint $table) {
            $table->dropForeign('wp_api_cgcfield_unit_group_indicator_unit_id_foreign');
            $table->dropForeign('wp_api_cgcfield_unit_group_cfield_g_cfield_id_foreign');
            $table->dropForeign('wp_api_cgcfield_unit_group_unit_group_id_foreign');
            /*******/
            $table->foreign('indicator_unit_id')->references('id')->on('api_units');
            $table->foreign('cfield_g_cfield_id')->references('id')->on('api_cfield_g_cfield');
            $table->foreign('unit_group_id')->references('id')->on('api_unit_groups');
        });
        Schema::table('api_cgcfield_unit_group_unit', function (Blueprint $table) {
            $table->dropForeign('wp_api_cgcfield_unit_group_unit_unit_id_foreign');
            $table->dropForeign('wp_api_cgcfield_unit_group_unit_cgcfield_unit_group_id_foreign');
            /*******/
            $table->foreign('unit_id')->references('id')->on('api_units');
            $table->foreign('cgcfield_unit_group_id')->references('id')->on('api_cgcfield_unit_group');
        });
        Schema::table('api_cgcfield_unit_group_ranges', function (Blueprint $table) {
            $table->dropForeign('wp_api_cgcfield_unit_group_ranges_cgcfield_unit_group_id_foreign');
            /*******/
            $table->foreign('cgcfield_unit_group_id')->references('id')->on('api_cgcfield_unit_group');
        });
        Schema::table('api_cfield_g_cfield_cfiled_value', function (Blueprint $table) {
            $table->dropForeign('wp_api_cfield_g_cfield_cfiled_value_c_field_value_id_foreign');
            $table->dropForeign('wp_api_cfield_g_cfield_cfiled_value_cfield_g_cfield_id_foreign');
            /*******/
            $table->foreign('c_field_value_id')->references('id')->on('api_c_field_values');
            $table->foreign('cfield_g_cfield_id')->references('id')->on('api_cfield_g_cfield');
        });
        Schema::table('api_cfield_g_cfield_cfiled_value', function (Blueprint $table) {
            $table->dropForeign('wp_api_cfield_g_cfield_cfiled_value_c_field_value_id_foreign');
            $table->dropForeign('wp_api_cfield_g_cfield_cfiled_value_cfield_g_cfield_id_foreign');
            /*******/
            $table->foreign('c_field_value_id')->references('id')->on('api_c_field_values');
            $table->foreign('cfield_g_cfield_id')->references('id')->on('api_cfield_g_cfield');
        });
        Schema::table('api_cgcfield_unit_group_ranges', function (Blueprint $table) {
            $table->dropForeign('wp_api_cgcfield_unit_group_ranges_unit_id_foreign');
            /*******/
            $table->foreign('unit_id')->references('id')->on('api_units');
        });
        Schema::table('api_c_field_values', function (Blueprint $table) {
            $table->dropForeign('wp_api_c_field_values_c_field_value_group_id_foreign');
            /*******/
            $table->foreign('c_field_value_group_id')->references('id')->on('api_c_field_value_groups');
        });
        Schema::table('api_c_field_value_c_field_product', function (Blueprint $table) {
            $table->dropForeign('wp_api_c_field_value_c_field_product_c_field_product_id_foreign');
            /*******/
            $table->foreign('c_field_product_id')->references('id')->on('api_cfield_product');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        //
    }
}
