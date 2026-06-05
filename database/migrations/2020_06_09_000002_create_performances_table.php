<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class CreateFaqsTable
 */
class CreatePerformancesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_performances', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('expert_id');
            $table->dateTime('date');
            $table->smallInteger('value');

            $table->timestamps();

            $table->foreign('expert_id')->references('id')->on('api_users');
            $table->index('date');
            $table->index('value');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_performances');
    }

}
