<?php


use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;


/**
 * Class AddSlugToCategoriesTable
 */
class AddSlugToCategoriesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_categories', function (Blueprint $table) {
            $table->string('slug')->after('alias')->nullable();

            $table->index('slug');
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
            $table->dropColumn('slug');
        });
    }

}


