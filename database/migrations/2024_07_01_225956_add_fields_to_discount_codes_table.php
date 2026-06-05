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
        Schema::table('api_discount_codes', function (Blueprint $table) {
            $table->string('code',20);
            $table->bigInteger('amount');
            $table->string('title');
            $table->unsignedInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('api_users')->onDelete('cascade');
            $table->dateTime('start_date_time')->nullable();
            $table->dateTime('end_date_time')->nullable();
            $table->string('type',1)->default('a'); //a => amount, p => percent
            $table->string('status')->default('p'); //p => pending, r => rejected, a => approved

            $table->engine = "InnoDB";
            // index
            $table->index('code');
            $table->index('status');
            $table->index('type');
            $table->index('start_date_time');
            $table->index('end_date_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_discount_codes', function (Blueprint $table) {
            $table->dropIndex('wp_api_discount_codes_code_index');
            $table->dropIndex('wp_api_discount_codes_status_index');
            $table->dropIndex('wp_api_discount_codes_type_index');
            $table->dropIndex('wp_api_discount_codes_start_date_time_index');
            $table->dropIndex('wp_api_discount_codes_end_date_time_index');
            $table->dropForeign('wp_api_discount_codes_user_id_foreign');
            $table->dropColumn('user_id');
            $table->dropColumn('code');
            $table->dropColumn('amount');
            $table->dropColumn('title');
            $table->dropColumn('start_date_time');
            $table->dropColumn('end_date_time');
            $table->dropColumn('type');
            $table->dropColumn('status');
        });
    }
};
