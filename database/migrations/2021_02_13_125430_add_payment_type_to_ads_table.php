<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPaymentTypeToAdsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_ads', function (Blueprint $table) {
            // w: wallet | g: gateway
            $table->string('payment_type', 1)->after('special')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_ads', function (Blueprint $table) {
            $table->dropColumn('payment_type');
        });
    }
}
