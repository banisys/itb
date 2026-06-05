<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUsingNewAttrStructureToCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_categories', function (Blueprint $table) {
            $table->boolean('using_new_attr_structure')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_categories', function (Blueprint $table) {
            $table->dropColumn('using_new_attr_structure');
        });
    }
}
