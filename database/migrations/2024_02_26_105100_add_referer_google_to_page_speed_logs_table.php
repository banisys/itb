<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('mysql_log')->table('page_speed_logs', function (Blueprint $table) {
            $table->rename('page_speed_logs_1');
        });

        Schema::connection('mysql_log')->create('page_speed_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('url', 1024);
            $table->float('time');
            $table->string('page', 100)->default('home');
            $table->string('ip');
            $table->string('referer')->nullable();
            $table->unsignedTinyInteger('referer_google')->default(0);
            $table->string('user_agent', 500)->nullable();
            $table->text('request_header')->nullable();
            $table->dateTime('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }
};
