<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTokenToken2Token3ToSmsLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('api_sms_logs', function (Blueprint $table) {
            $table->string('token3',100)->nullable()->after('tokens');
            $table->string('token2',100)->nullable()->after('tokens');
            $table->string('token',100)->nullable()->after('tokens');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('api_sms_logs', function (Blueprint $table) {
            $table->dropColumn('token');
            $table->dropColumn('token2');
            $table->dropColumn('token3');
        });
    }
}
