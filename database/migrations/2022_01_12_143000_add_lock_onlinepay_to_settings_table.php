<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Class AddLockOnlinepayToSettingsTable
 */
class AddLockOnlinepayToSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        $now = Carbon::now();
        DB::table('api_settings')->insert([[
            'name' => 'onlinepay',
            'label' => 'پرداخت آنلاین',
            'description' => 'تعیین کنید که درگاه پرداخت آنلاین فعال باشد یا خیر!',
            'type' => 'text',
            'value' => 1,
            'values' => '[]',
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
        ]]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        DB::table('api_settings')->where('name', 'onlinepay')->delete();
    }
}
