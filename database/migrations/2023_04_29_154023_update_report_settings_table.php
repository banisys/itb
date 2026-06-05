<?php

use App\Models\ReportSetting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $settings = ReportSetting::where('model','like','%App%')->get();

        foreach ($settings as $setting){
            $setting->model = str_replace('App', "App\Models", $setting->model);
            $setting->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $settings = ReportSetting::where('model','like','%App%')->get();

        foreach ($settings as $setting){
            $setting->model = str_replace('App\Models', 'App', $setting->model);
            $setting->save();
        }
    }
};
