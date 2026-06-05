<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHideStatusToMessagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_messages', function (Blueprint $table) {
            $table->boolean('sender_hide_status')->default(0)->after('receiver_status');
            $table->boolean('receiver_hide_status')->default(0)->after('sender_hide_status');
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
            $table->dropColumn('sender_hide_status');
            $table->dropColumn('receiver_hide_status');
        });
    }
}
