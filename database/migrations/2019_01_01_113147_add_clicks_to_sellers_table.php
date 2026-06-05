<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddClicksToSellersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_sellers', function (Blueprint $table) {
            $table->bigInteger('clicks')->default(0)->after('status');
            $table->bigInteger('clicks_update')->default(0)->after('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_sellers', function (Blueprint $table) {
            $table->dropColumn('clicks');
            $table->dropColumn('clicks_update');
        });
    }
}
