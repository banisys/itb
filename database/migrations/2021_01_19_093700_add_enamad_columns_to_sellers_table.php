<?php


use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;


/**
 * Class AddEnamadColumnsToSellersTable
 */
class AddEnamadColumnsToSellersTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_sellers', function (Blueprint $table) {
            $table->string('enamad', 1)->default('n'); //n: notset, h: has, d: doesn't have, e: expired
            $table->date('enamad_date')->nullable();

            $table->index('enamad');
            $table->index('enamad_date');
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
            $table->dropColumn('enamad');
            $table->dropColumn('enamad_date');
        });
    }

}


