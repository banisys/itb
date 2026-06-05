<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTicketingMessagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_ticketing_messages', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('ticket_id');
            $table->unsignedInteger('ticketing_log_id')->nullable();
            $table->text('text')->nullable();
            $table->unsignedInteger('sender_id')->nullable();
            $table->unsignedInteger('ticketing_group_id')->nullable();
            $table->timestamps();
            $table->foreign('sender_id')->references('id')->on('api_users');//required without dependency
            $table->foreign('ticket_id')->references('id')->on('api_tickets')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('ticketing_group_id')->references('id')->on('api_ticketing_groups');//required without dependency
            $table->foreign('ticketing_log_id')->references('id')->on('api_ticketing_logs')->onDelete('cascade')->onUpdate('cascade');
            $table->index('created_at');
            $table->index('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_ticketing_messages');
    }
}
