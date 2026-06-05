<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddStatusCodeToRedirectsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_redirects', function (Blueprint $table) {
            $table->string('status_code', 4)->nullable();
            $table->string('http_referer', 1000)->nullable();

            //$table->unique('request');
            $table->index('request');
            $table->index('destination');
            $table->index('status_code');
            $table->index('http_referer');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_redirects', function (Blueprint $table) {
            $table->dropColumn('status_code');
            $table->dropColumn('http_referer');

            $table->dropIndex('wp_api_redirects_request_index');
            $table->dropIndex('wp_api_redirects_destination_index');

            $table->dropTimestamps();
        });
    }

}


