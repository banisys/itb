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
        Schema::table('api_discount_logs', function (Blueprint $table) {
            $table->dropColumn('code');
            $table->dropColumn('used');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_discount_logs', function (Blueprint $table) {
            $table->string('code')->nullable();
            $table->boolean('used')->default(false);
        });
    }
};
