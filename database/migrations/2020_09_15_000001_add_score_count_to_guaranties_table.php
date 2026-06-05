<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddScoreCountToGuarantiesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_guaranties', function (Blueprint $table) {
            $table->integer('score_1_count')->default(0);
            $table->integer('score_2_count')->default(0);
            $table->integer('score_3_count')->default(0);
            $table->integer('score_4_count')->default(0);
            $table->integer('score_5_count')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_guaranties', function (Blueprint $table) {
            $table->dropColumn('score_1_count');
            $table->dropColumn('score_2_count');
            $table->dropColumn('score_3_count');
            $table->dropColumn('score_4_count');
            $table->dropColumn('score_5_count');
        });
    }


}


