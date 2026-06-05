<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

/**
 * Class AddAvgToPricesSnapshotsTable
 */
class AddAvgToPricesSnapshotsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_prices_snapshots', function (Blueprint $table) {
            $table->integer('avg');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_prices_snapshots', function (Blueprint $table) {
            $table->dropColumn('avg');
        });
    }
}
