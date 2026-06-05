<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNotifyToTasksTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_tasks', function (Blueprint $table) {
            $table->tinyInteger('notify')->default(0);

            $table->index('notify');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_tasks', function (Blueprint $table) {
            $table->dropColumn('notify');
        });
    }

}


