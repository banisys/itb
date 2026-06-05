<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class CreateSbBotLogsTable2
 */
class CreateSbBotLogsTable2 extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::dropIfExists('api_sb_botlogs');
        Schema::create('api_sb_bot_logs', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('admin_id');
            $table->unsignedInteger('sb_bot_id');
            $table->string('text', 512);
            $table->timestamps();

            $table->foreign('admin_id')->references('id')->on('api_users');
            $table->foreign('sb_bot_id')->references('id')->on('api_sb_bots');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_sb_bot_logs');
    }

}
