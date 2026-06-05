<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStockSelectorTypeToBotsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_bots', function (Blueprint $table) {
            $table->string('stock_selector')->nullable();
            $table->string('stock_selector_type',1)->default('s'); // m => meta, s => selector, x => xpath, a => application/json
            $table->string('stock_attr')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_bots', function (Blueprint $table) {
            $table->dropColumn('stock_selector');
            $table->dropColumn('stock_selector_type');
            $table->dropColumn('stock_attr');
        });
    }
}
