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
        Schema::connection('mysql_log')->create('page_speed_logs', function (Blueprint $table) {
            $table->id();
            $table->string('url', 1024);
            $table->float('time');
            $table->dateTime('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('mysql_log')->table('page_speed_logs', function (Blueprint $table) {
            $table->dropIfExists();
        });
    }

};
