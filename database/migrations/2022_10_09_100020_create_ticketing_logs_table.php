<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTicketingLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_ticketing_logs', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('ticketing_group_id');
            $table->unsignedInteger('ticket_id');
            $table->string('status', 2)->default('wa');
            $table->string('explain', 1300)->nullable();
            $table->string('type',60)->nullable();//status ticketing_group_id
            $table->timestamps();
            //INDEXES
            $table->index('status');
            $table->foreign('ticket_id')->references('id')->on('api_tickets');//required without dependency
            $table->foreign('ticketing_group_id')->references('id')->on('api_ticketing_groups');//required without dependency
            $table->foreign('user_id')->references('id')->on('api_users');//required without dependency
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_ticketing_logs');
    }
}
