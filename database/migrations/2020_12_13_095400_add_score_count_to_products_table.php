<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddScoreCountToProductsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_products', function (Blueprint $table) {
            $table->integer('score_5_count')->default(0);
            $table->integer('score_4_count')->default(0);
            $table->integer('score_3_count')->default(0);
            $table->integer('score_2_count')->default(0);
            $table->integer('score_1_count')->default(0);

            // index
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
    public function down(): void
    {
        Schema::table('api_products', function (Blueprint $table) {
            $table->dropColumn('score_5_count');
            $table->dropColumn('score_4_count');
            $table->dropColumn('score_3_count');
            $table->dropColumn('score_2_count');
            $table->dropColumn('score_1_count');
        });
    }


}


