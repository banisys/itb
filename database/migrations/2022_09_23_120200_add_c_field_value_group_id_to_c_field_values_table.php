<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCFieldValueGroupIdToCFieldValuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_c_field_values', function (Blueprint $table) {
            $table->unsignedInteger('c_field_value_group_id')->nullable()->after('id');
            $table->foreign('c_field_value_group_id')->references('id')->on('api_c_field_value_groups')->onDelete('set null')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_c_field_values', function (Blueprint $table) {
            $table->dropForeign(['c_field_value_group_id']);
            $table->dropColumn('c_field_value_group_id');
        });
    }
}
