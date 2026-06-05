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
        Schema::table('api_invoices', function (Blueprint $table) {
            $table->unsignedInteger('seller_personality_id')->nullable();
            $table->foreign('seller_personality_id')
                ->references('id')
                ->on('api_seller_personalities')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_invoices', function (Blueprint $table) {
            $table->dropForeign('wp_api_invoices_seller_personality_id_foreign');
            $table->dropColumn('seller_personality_id');
        });
    }
};
