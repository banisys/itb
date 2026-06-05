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
        Schema::table('api_crawler_categories', function (Blueprint $table) {
            $table->unique(['link', 'bot_id'], 'link_bot_id_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_crawler_categories', function (Blueprint $table) {
            $table->dropUnique('link_bot_id_unique');
        });
    }
};
