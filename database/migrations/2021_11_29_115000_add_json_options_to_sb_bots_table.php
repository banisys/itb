<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class AddJsonOptionsToSbBotsTable
 */
class AddJsonOptionsToSbBotsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_sb_bots', function (Blueprint $table) {
            $table->boolean('json_options')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_sb_bots', function (Blueprint $table) {
            $table->dropColumn('json_options');
        });
    }

}


