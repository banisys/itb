<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePythonBotsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_python_bots', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('id')->on('api_users');
            $table->string('currency', 1)->default('r'); //r:rial, t:tooman
            $table->integer('period')->default(60);
            $table->string('status', 1)->default('p'); //a:approved, p:pending, r:rejected
            $table->boolean('active')->default(1);
            $table->string('comment', 1000)->nullable();
            $table->unsignedInteger('user_agent_id')->nullable();
            $table->foreign('user_agent_id')->references('id')->on('api_python_bot_user_agents');
            $table->boolean('is_ssr')->default(false);
            $table->boolean('processing')->default(false);
            $table->tinyInteger('attempts')->default(0);

            // Index
            $table->index('currency');
            $table->index('period');
            $table->index('status');
            $table->index('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_python_bots');
    }
}
