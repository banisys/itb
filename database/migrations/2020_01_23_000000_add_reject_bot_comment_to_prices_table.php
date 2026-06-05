<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddRejectBotCommentToPricesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_prices', function (Blueprint $table) {
            $table->string('reject_bot_comment')->nullable()->after('bot_status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_prices', function (Blueprint $table) {
            $table->dropColumn('reject_bot_comment');
        });
    }

}


