<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddCacheDurationToSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        DB::table('api_settings')->insert([[
            'name' => 'ads.cache-duration',
            'label' => 'مدت زمان کش آگهی ها (بر حسب ثانیه)',
            'description' => 'مدت زمان کش آگهی ها (بر حسب ثانیه)',
            'type' => 'text',
            'value' => 1800,
            'values' => '[]',
            'status' => 'p',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        DB::table('api_settings')->where('name', 'ads.cache-duration')->delete();
    }
}
