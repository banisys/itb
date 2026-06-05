<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddScoreToSellersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('api_sellers', function (Blueprint $table) {
            $table->float('users_score_average', 8)->after('clicks')->default(0);
            $table->unsignedInteger('users_score_count')->after('users_score_average')->default(0);
            $table->integer('score_5_count')->default(0);
            $table->integer('score_4_count')->default(0);
            $table->integer('score_3_count')->default(0);
            $table->integer('score_2_count')->default(0);
            $table->integer('score_1_count')->default(0);
            $table->index('score_5_count');
            $table->index('score_4_count');
            $table->index('score_3_count');
            $table->index('score_2_count');
            $table->index('score_1_count');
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
            $table->dropColumn('users_score_average');
            $table->dropColumn('users_score_count');
            $table->dropColumn('score_5_count');
            $table->dropColumn('score_4_count');
            $table->dropColumn('score_3_count');
            $table->dropColumn('score_2_count');
            $table->dropColumn('score_1_count');
        });
    }
}
