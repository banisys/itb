<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddAttemptsLastUpdatedByToPricesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_prices', function (Blueprint $table) {
            $table->integer('attempts')->after('processing')->default(0);
            $table->string('last_updated_by', 3)->after('attempts')->default('MAN'); // MAN, BOT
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
            $table->dropColumn('attempts');
            $table->dropColumn('last_updated_by');
        });
    }

}
