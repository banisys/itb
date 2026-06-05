<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('api_temp_users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('mobile', 50);
            $table->string('email')->nullable();
            $table->string('mobile_activation_code', 12)->nullable();
            $table->string('email_activation_code', 12)->nullable();
            $table->dateTime('mobile_activation_sent_at')->nullable();
            $table->dateTime('email_activation_sent_at')->nullable();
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
        Schema::dropIfExists('api_temp_users');
    }
}
