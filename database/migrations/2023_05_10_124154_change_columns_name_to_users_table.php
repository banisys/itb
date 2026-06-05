<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('api_users', function (Blueprint $table) {
            $table->renameColumn('login_code', 'otp_code');
            $table->renameColumn('login_code_sent_at', 'otp_code_sent_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_users', function (Blueprint $table) {
            $table->renameColumn('otp_code', 'login_code');
            $table->renameColumn('otp_code_sent_at ', 'login_code_sent_at');
        });
    }
};
