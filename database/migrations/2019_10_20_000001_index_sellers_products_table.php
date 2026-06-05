<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class IndexSellersProductsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_sellers_products', function (Blueprint $table) {
            $table->index('name');
            $table->index('processing');
            $table->index('attempts');
            $table->index('status');
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_sellers_products', function (Blueprint $table) {

        });
    }

}
