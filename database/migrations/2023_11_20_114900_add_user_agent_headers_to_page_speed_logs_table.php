<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::connection('mysql_log')->table('page_speed_logs')->truncate();

        Schema::connection('mysql_log')->table('page_speed_logs', function (Blueprint $table) {
            $table->string('user_agent', 500)->after('ip')->nullable();
            $table->text('request_header')->after('user_agent')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('mysql_log')->table('page_speed_logs', function (Blueprint $table) {
            $table->dropColumn('user_agent');
            $table->dropColumn('request_header');
        });
    }
};
