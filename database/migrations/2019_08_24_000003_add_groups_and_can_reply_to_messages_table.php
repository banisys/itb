<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddGroupsAndCanReplyToMessagesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_messages', function (Blueprint $table) {
            $table->string('sender_group', 10);
            $table->string('receiver_group', 10);
            $table->unsignedTinyInteger('can_reply')->default(1);

            $table->index('sender_group');
            $table->index('receiver_group');
            $table->index('can_reply');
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
            $table->dropColumn('sender_group');
            $table->dropColumn('receiver_group');
            $table->dropColumn('can_reply');
        });
    }

}
