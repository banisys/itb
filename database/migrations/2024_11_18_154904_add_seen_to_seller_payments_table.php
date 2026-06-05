<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('api_seller_payments', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->boolean('seen')->default(0)->after('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_seller_payments', function (Blueprint $table) {
            $table->string('status', 1)->default('p');
            $table->dropColumn('seen');
        });
    }
};
