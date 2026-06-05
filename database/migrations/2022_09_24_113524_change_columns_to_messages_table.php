<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumnsToMessagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_messages', function (Blueprint $table) {
            $table->renameColumn('user_reciever_id', 'user_receiver_id');
            $table->renameColumn('reciever_status', 'receiver_status');
            $table->renameColumn('reciever_group', 'receiver_group');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_messages', function (Blueprint $table) {
            $table->renameColumn('user_receiver_id', 'user_reciever_id');
            $table->renameColumn('receiver_status', 'reciever_status');
            $table->renameColumn('receiver_group', 'reciever_group');
        });
    }
}
