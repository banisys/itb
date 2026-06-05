<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWalletToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_users', function (Blueprint $table) {
            $table->integer('wallet_credit')->after('password')->default(0);
            $table->integer('wallet_gift_credit')->after('wallet_credit')->default(0);
            $table->timestamp('wallet_gift_credit_expire')->after('wallet_gift_credit')->nullable();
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
            $table->dropColumn('wallet_credit');
            $table->dropColumn('wallet_gift_credit');
            $table->dropColumn('wallet_gift_credit_expire');
        });
    }
}
