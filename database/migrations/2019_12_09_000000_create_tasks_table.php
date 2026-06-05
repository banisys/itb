<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 *
 * Class CreateSalesExpertStoreTable
 * Intermediate tables for keep sales experts stores
 *
 */
class CreateTasksTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_tasks', function (Blueprint $table) {
            $table->increments('id');
            $table->dateTime('dodate')->default('0000-00-00 00:00:00');
            $table->string('comment', 1000);
            $table->string('status', 1)->default('c'); // c: created, p: past, d: done

            $table->timestamps();

            $table->index('status');
            $table->index('dodate');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_tasks');
    }

}
