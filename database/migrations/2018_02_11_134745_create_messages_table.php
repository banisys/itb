<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMessagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_messages', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('parent_id')->nullable();
            $table->unsignedInteger('user_sender_id')->nullable();
            $table->unsignedInteger('user_receiver_id')->nullable();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('mobile')->nullable();
            $table->string('address')->nullable();
            $table->string('tel')->nullable();
            $table->string('subject');
            $table->text('text');
            $table->string('ip', 15);
            $table->string('sender_status', 1)->default('u'); // u: unread, r: read
            $table->string('receiver_status', 1)->default('u'); // u: unread, r: read
            $table->timestamps();

            $table->foreign('parent_id')->references('id')->on('api_messages');
            $table->foreign('user_sender_id')->references('id')->on('api_users');
            $table->foreign('user_receiver_id')->references('id')->on('api_users');


            // Index
            $table->index('subject');
            $table->index('ip');
            $table->index('sender_status');
            $table->index('receiver_status');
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
        Schema::dropIfExists('api_messages');
    }
}
