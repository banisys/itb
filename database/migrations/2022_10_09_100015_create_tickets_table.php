<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_tickets', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('ticketing_group_id');
            $table->string('subject', 191);
            $table->string('status', 2)->default('wa');
            // wa: waiting for an answer,
            // ui: under investigation,
            // cr: customer response,
            // a: answered,
            // c: closed
            $table->timestamps();
            //RELATIONS
            $table->foreign('user_id')->references('id')->on('api_users')->onDelete('cascade')->onUpdate('cascade');
            //$table->foreign('user_receiver_id')->references('id')->on('api_users');
            $table->foreign('ticketing_group_id')->references('id')->on('api_ticketing_groups');//required without dependency
            //INDEXES
            $table->index('subject');
            $table->index('status');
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
        Schema::dropIfExists('api_tickets');
    }
}
