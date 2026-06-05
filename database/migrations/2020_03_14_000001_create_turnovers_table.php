<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class CreateFaqsTable
 */
class CreateTurnoversTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_turnovers', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('expert_id');
            $table->smallInteger('year');
            $table->smallInteger('month');
            $table->bigInteger('target');       // How much money must a sales expert make
            $table->bigInteger('turnover');     //

            $table->timestamps();

            $table->foreign('expert_id')->references('id')->on('api_users');
            $table->index('year');
            $table->index('month');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_turnovers');
    }

}
