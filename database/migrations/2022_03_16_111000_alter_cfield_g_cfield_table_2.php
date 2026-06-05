<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

/**
 * Class AlterCfieldGCfieldTable2
 */
class AlterCfieldGCfieldTable2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_cfield_g_cfield', function (Blueprint $table) {
            // primary
            $table->primary(['cfield_id', 'g_cfield_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        if (Config::get('app.debug')) {
            DB::unprepared('SET FOREIGN_KEY_CHECKS = 0;');
        }

        Schema::table('api_cfield_g_cfield', function (Blueprint $table) {
            // remove foreign key
            $table->dropForeign('wp_api_cfield_g_cfield_g_cfield_id_foreign');
            $table->dropForeign('wp_api_cfield_g_cfield_cfield_id_foreign');

            $table->dropPrimary(['brand_id', 'category_id']);

            // add foreign key
            $table->foreign('cfield_id')->references('id')->on('api_cfields');
            $table->foreign('g_cfield_id')->references('id')->on('api_g_cfields');
        });

        DB::unprepared('SET FOREIGN_KEY_CHECKS = 1;');
    }

}




