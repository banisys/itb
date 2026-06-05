<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UniqueIndexPricesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_prices', function (Blueprint $table) {
            $table->unique(['user_id','product_id'],'wp_api_prices_unique_index');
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
            $table->dropIndex('wp_api_prices_unique_index');
        });
    }
}
