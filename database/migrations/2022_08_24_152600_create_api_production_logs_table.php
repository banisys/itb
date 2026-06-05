<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class CreateApiProductionLogsTable
 */
class CreateApiProductionLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_production_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('stage', 50)->nullable();
            $table->string('last_now', 17)->nullable();
            $table->dateTime('start_at')->nullable();
            $table->dateTime('end_at')->nullable();
            $table->integer('duration')->nullable();
            $table->integer('attempts')->default(1);
            $table->string('version', 5)->nullable();
            $table->tinyInteger('processing')->default(1);

            $table->timestamps();

            // index
            $table->index('processing');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_production_logs');
    }

}
