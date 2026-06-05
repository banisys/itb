<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddZoomToLatLonLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_lat_lon_logs', function (Blueprint $table) {
            $table->smallInteger('zoom')->after('lon')->default(12);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_lat_lon_logs', function (Blueprint $table) {
            $table->dropColumn('zoom');
        });
    }
}
