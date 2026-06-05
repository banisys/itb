<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePythonBotUserAgentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('api_python_bot_user_agents', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title',40);
            $table->string('value');
            $table->string('status',1)->default('u'); // p => publish , u => unpublish
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('api_python_bot_user_agents');
    }
}
