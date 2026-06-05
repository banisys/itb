<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddBasketToSellersTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_sellers', function (Blueprint $table) {
            $table->string('basket', 1)->default(''); // f: free, r: registered, p: pause, b: black, a: assigned

            // index
            $table->index('basket');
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
            $table->dropColumn('basket');
        });
    }

}


