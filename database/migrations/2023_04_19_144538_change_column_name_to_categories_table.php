<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumnNameToCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('api_categories', function (Blueprint $table) {
            $table->renameColumn('using_new_attr_structure', 'showing_group_base_filters');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('api_categories', function (Blueprint $table) {
            $table->renameColumn('showing_group_base_filters', 'using_new_attr_structure');
        });
    }
}
