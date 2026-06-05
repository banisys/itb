<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBotsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_bots', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->string('currency', 1); //r:rial, t:tooman
            $table->integer('period')->default(60);
            $table->string('selector')->nullable();
            $table->string('status', 1)->default('p'); //a:approved, p:pending, r:rejected
            $table->unsignedInteger('active')->default(1);
            $table->string('comment', 1000)->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('api_users');

            // Index
            $table->index('currency');
            $table->index('period');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_bots');
    }
}
