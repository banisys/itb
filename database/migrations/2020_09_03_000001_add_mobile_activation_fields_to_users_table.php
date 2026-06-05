<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddMobileActivationFieldsToUsersTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_users', function (Blueprint $table) {
            $table->string('mobile_activation_code')->after('activation_code')->nullable();
            $table->unsignedTinyInteger('active_email')->after('active')->default(0);
            $table->unsignedTinyInteger('active_mobile')->after('active')->default(0);
            $table->unsignedTinyInteger('activation_sent_times')->default(0);
            $table->unsignedTinyInteger('verification_tries')->default(0);
            $table->timestamp('mobile_activation_sent_at')->nullable();
            $table->timestamp('email_activation_sent_at')->nullable();

            // Index
            $table->index('active_email');
            $table->index('active_mobile');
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
            $table->dropColumn('mobile_activation_code');
            $table->dropColumn('active_email');
            $table->dropColumn('active_mobile');
            $table->dropColumn('activation_sent_times');
            $table->dropColumn('verification_tries');
            $table->dropColumn('mobile_activation_sent_at');
            $table->dropColumn('email_activation_sent_at');
        });
    }


}


