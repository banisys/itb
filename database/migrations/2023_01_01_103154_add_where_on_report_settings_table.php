<?php

use App\Models\ReportSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWhereOnReportSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('api_report_settings', function (Blueprint $table) {
            $table->string('where', 200)->after('selection');
        });

        $report_setting = ReportSetting::where('title','custom_users')->where('unit','t')->first();
        if ($report_setting){
            $report_setting->where = 'role.is_operator:1,active:1';
            $report_setting->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_report_settings', function (Blueprint $table) {
            $table->dropColumn('where');
        });
    }
}
