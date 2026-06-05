<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class AddPassageIdToSellersTable
 */
class AddPassageIdToSellersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('api_sellers', function (Blueprint $table) {
            $table->unsignedInteger('passage_id')->nullable();
            $table->foreign('passage_id')->references('id')->on('api_passages');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('api_sellers', function (Blueprint $table) {
            $table->dropForeign('wp_api_sellers_passage_id_foreign');
            $table->dropColumn('passage_id');
        });
    }
}
