<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AddLockPricingToProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_products', function (Blueprint $table) {
            $table->tinyInteger('lock_pricing')->default(0);

            // index
            $table->index('lock_pricing');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_products', function (Blueprint $table) {
            $table->dropColumn('lock_pricing');
        });
    }
}
