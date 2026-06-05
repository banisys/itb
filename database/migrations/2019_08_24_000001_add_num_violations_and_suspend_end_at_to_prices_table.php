<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNumViolationsAndSuspendEndAtToPricesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_prices', function (Blueprint $table) {
            $table->unsignedTinyInteger('num_violations')->default(0);
            $table->dateTime('suspend_end_at')->nullable();

            $table->index('num_violations');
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
            $table->dropColumn('num_violations');
            $table->dropColumn('suspend_end_at');
        });
    }

}
