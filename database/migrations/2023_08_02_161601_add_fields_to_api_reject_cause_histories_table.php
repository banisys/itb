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
        Schema::table('api_python_bot_reject_histories', function (Blueprint $table) {
            $table->string('old_status','2');
            $table->string('new_status','2');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_python_bot_reject_histories', function (Blueprint $table) {
            $table->dropColumn('old_status');
            $table->dropColumn('new_status');
        });
    }
};
