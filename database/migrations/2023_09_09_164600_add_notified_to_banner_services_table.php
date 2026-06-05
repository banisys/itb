<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('api_banner_services', function (Blueprint $table) {
            $table->renameColumn('message_sent', 'notified');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_banner_services', function (Blueprint $table) {
            $table->renameColumn('notified', 'message_sent');
        });
    }

};
