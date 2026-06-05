<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

/**
 * Class ChangeBotUrlSizeInPricesTable
 */
class ChangeBotUrlSizeInPricesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_prices', function (Blueprint $table) {
            $table->string('bot_url', 1000)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_prices', function (Blueprint $table) {
            $table->string('bot_url', 500)->change();
        });
    }

}
