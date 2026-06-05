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
        Schema::table('api_seller_service_items', function (Blueprint $table) {
            $table->string('type',10)->nullable();
            $table->integer('gift')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_seller_service_items', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('gift');
        });
    }
};
