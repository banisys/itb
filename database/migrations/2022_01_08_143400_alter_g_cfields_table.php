<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class AlterGCfieldsTable
 */
class AlterGCfieldsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_g_cfields', function (Blueprint $table) {
            $table->dropColumn('name');
            $table->string('nickname')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_g_cfields', function (Blueprint $table) {
            $table->dropColumn('nickname');
            $table->string('name')->nullable();
        });
    }

}
