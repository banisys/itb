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
        Schema::connection('mysql_log')->table('crawler_logs', function (Blueprint $table) {
            $table->unsignedInteger('bot_id')->nullable();
        });

        Schema::table('api_python_bots', function (Blueprint $table) {
            $table->string('start_crawl_date_time')->nullable();
            $table->string('end_crawl_date_time')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('mysql_log')->table('crawler_logs', function (Blueprint $table) {
            $table->dropColumn('bot_id');
        });
        Schema::table('api_python_bots', function (Blueprint $table) {
            $table->dropColumn('start_crawl_date_time');
            $table->dropColumn('end_crawl_date_time');
        });
    }
};
