<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\PageSpeedLog;

return new class extends Migration {

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('mysql_log')->table('page_speed_logs', function (Blueprint $table) {
            $table->string('page', 100)->after('time')->default('home');
        });

        PageSpeedLog::where('url', 'like', '%p_%.aspx%')->update([
            'page' => 'product'
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('mysql_log')->table('page_speed_logs', function (Blueprint $table) {
            $table->dropColumn('page');
        });
    }

};
