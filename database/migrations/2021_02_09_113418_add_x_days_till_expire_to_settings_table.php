<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddXDaysTillExpireToSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        DB::table('api_settings')->insert([[
            'name' => 'ads.x-days-till-expire',
            'label' => 'قابلیت تمدید آگهی بعد از x روز مانده به تاریخ انقضا',
            'description' => 'با تعیین این مقدار، کاربر میتواند تنها بعد از x روز مانده به تاریخ انقضای آگهی، آگهی خود را تمدید نماید.',
            'type' => 'text',
            'value' => 7,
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
        DB::table('api_settings')->where('name', 'ads.x-days-till-expire')->delete();
    }
}
