<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class IndexCreatedAtPricesSnapshotsTable
 */
class IndexCreatedAtPricesSnapshotsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_prices_snapshots', function (Blueprint $table) {
            $table->index('created_at');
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
            $table->dropIndex('wp_api_prices_snapshots_created_at_index');
        });
    }

}
