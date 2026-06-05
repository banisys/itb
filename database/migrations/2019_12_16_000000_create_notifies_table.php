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
class CreateNotifiesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_notifies', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->string('notifiable_type');
            $table->unsignedInteger('notifiable_id');

            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('api_users');
            $table->index('notifiable_type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_notifies');
    }

}
