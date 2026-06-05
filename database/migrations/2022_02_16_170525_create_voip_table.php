<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class CreateVoipTable
 */
class CreateVoipTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_voip', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('from', 15);
            $table->string('to', 15);
            $table->string('unique_id', 20);
            $table->string('type', 3); // in / out / int
            $table->timestamp('start_date_time')->nullable();
            $table->timestamp('answer_date_time')->nullable();
            $table->timestamp('end_date_time')->nullable();
            $table->unsignedSmallInteger('wait_time')->nullable();
            $table->unsignedSmallInteger('call_time')->nullable();
            $table->string('status', '20')->nullable(); // ANSWERED | And whatever issabel returns
            $table->string('call_status', '20')->nullable(); // ANSWER | And whatever issabel returns
            $table->string('filename')->nullable();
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
        Schema::dropIfExists('api_voip');
    }
}
