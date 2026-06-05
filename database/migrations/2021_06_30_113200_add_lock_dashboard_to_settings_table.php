<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddLockDashboardToSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        DB::table('api_settings')->insert([[
            'name' => 'lock.dashboard',
            'label' => 'غیر فعال کردن لاگین',
            'description' => 'داشبورد برای تمامی کاربران بجز سوپر ادمین غیر فعال می شود!',
            'type' => 'text',
            'value' => 0,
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
        DB::table('api_settings')->where('name', 'lock.dashboard')->delete();
    }
}
