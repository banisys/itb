<?php

use Carbon\Carbon;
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
            $table->string('year', 4)->after('page')->default('');
            $table->string('month', 2)->after('year')->default('');
            $table->string('day', 2)->after('month')->default('');

            // index
            $table->index('year');
            $table->index(['year', 'month']);
            $table->index(['year', 'month', 'day']);
        });

        PageSpeedLog::chunk(10000, function ($page_speed_logs) {
            foreach ($page_speed_logs as $page_speed_log) {
                $date = Carbon::createFromFormat('Y-m-d H:i:s', $page_speed_log->created_at);
                $page_speed_log->year = $date->format('Y');
                $page_speed_log->month = $date->format('m');
                $page_speed_log->day = $date->format('d');
                $page_speed_log->save();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('mysql_log')->table('page_speed_logs', function (Blueprint $table) {
            $table->dropColumn('year');
            $table->dropColumn('month');
            $table->dropColumn('day');
        });
    }

};
