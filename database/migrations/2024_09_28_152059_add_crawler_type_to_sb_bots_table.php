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
        Schema::table('api_sb_bots', function (Blueprint $table) {
            $table->tinyInteger('crawler_type')->default(0)->comment('0:wordpress, 1:python');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_sb_bots', function (Blueprint $table) {
            $table->dropColumn('crawler_type');
        });
    }
};
