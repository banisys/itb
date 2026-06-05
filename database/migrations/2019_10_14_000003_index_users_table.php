<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class IndexUsersTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_users', function (Blueprint $table) {
            $table->index('birth_date');
            $table->index('mobile');
            $table->index('activation_code');
            $table->index('remember_token');
            $table->index('created_at');
            $table->index('updated_at');
            $table->index('email_verified_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_users', function (Blueprint $table) {
            //
        });
    }

}
