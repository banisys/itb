<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddScoreToGuarantiesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_guaranties', function (Blueprint $table) {
            $table->float('users_score_average', 8)->after('score')->default(0);
            $table->unsignedInteger('users_score_count')->after('users_score_average')->default(0);
            $table->float('score', 8)->default(0)->change();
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
            $table->dropColumn('users_score_average');
            $table->dropColumn('users_score_count');
        });
    }

}
