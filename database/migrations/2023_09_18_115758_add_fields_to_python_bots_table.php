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
        Schema::table('api_python_bots', function (Blueprint $table) {
            $table->integer('csr_sync_requests')->default(10);
            $table->integer('ssr_sync_requests')->default(10);

            $table->integer('csr_per_minute_requests')->default(100);
            $table->integer('ssr_per_minute_requests')->default(100);

            $table->integer('csr_per_hour_requests')->default(1000);
            $table->integer('ssr_per_hour_requests')->default(1000);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(Schema::hasColumns('api_python_bots',[
            'csr_per_minute_requests',
            'ssr_per_minute_requests',
            'csr_sync_requests',
            'ssr_sync_requests',
            'csr_per_hour_requests',
            'ssr_per_hour_requests'
        ])){
            Schema::table('api_python_bots', function (Blueprint $table) {
                $table->dropColumn('csr_per_minute_requests');
                $table->dropColumn('ssr_per_minute_requests');
                $table->dropColumn('csr_sync_requests');
                $table->dropColumn('ssr_sync_requests');
                $table->dropColumn('csr_per_hour_requests');
                $table->dropColumn('ssr_per_hour_requests');
            });
        }

    }
};
