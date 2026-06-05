<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Class AddItTakhfifExtendTimeToSettingsTable
 */
class AddItTakhfifExtendTimeToSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        DB::table('api_settings')->insert([[
            'name' => 'it-takhfif.extend-time',
            'label' => 'مدت فعال ماندن بنر آی تی تخفیف بعد از اتمام',
            'description' => 'مدت زمانی که بنر آی تی تخفیف بعد از پایان زمان تخفیف باید نمایش داده شود (بر حسب ساعت)',
            'type' => 'text',
            'value' => 24,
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
        DB::table('api_settings')->where('name', 'it-takhfif.extend-time')->delete();
    }
}
