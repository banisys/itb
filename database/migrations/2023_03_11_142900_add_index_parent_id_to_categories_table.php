<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class AddIndexParentIdToCategoriesTable
 */
class AddIndexParentIdToCategoriesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('api_categories', function (Blueprint $table) {
            $table->index('parent_id', 'idx_categories_parent_id');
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
            $table->dropIndex('idx_categories_parent_id');
        });
    }

}
