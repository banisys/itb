<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddTaskIdToStoreRelationsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_store_relations', function (Blueprint $table) {
            $table->unsignedInteger('task_id')->nullable();

            $table->foreign('task_id')->references('id')->on('api_tasks');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_store_relations', function (Blueprint $table) {
            $table->dropForeign('wp_api_store_relations_task_id_foreign');
            $table->dropColumn('task_id');
        });
    }

}


