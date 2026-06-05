<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class IndexPricesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_prices', function (Blueprint $table) {
            $table->index('updating');
            $table->index('attempts');
            $table->index('last_updated_by');
            $table->index('created_at');
            $table->index('suspend_end_at');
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

        });
    }

}
