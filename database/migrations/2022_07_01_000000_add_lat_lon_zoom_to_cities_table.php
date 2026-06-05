<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class AddLatLonZoomToCitiesTable
 */
class AddLatLonZoomToCitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_cities', function (Blueprint $table) {
            $table->string('lat')->nullable()->after('status');
            $table->string('lon')->nullable()->after('lat');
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
        Schema::table('api_cities', function (Blueprint $table) {
            $table->dropColumn('lat');
            $table->dropColumn('lon');
            $table->dropColumn('zoom');
        });
    }
}
