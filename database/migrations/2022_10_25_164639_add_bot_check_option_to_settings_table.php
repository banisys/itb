<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

class AddBotCheckOptionToSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Setting::create([
            'name' => 'time_overlap_for_bot_de_active',
            'label' => 'مدت زمان (فرصت) جهت تمدید قرار داد',
            'description' => 'با تنظیم این مقدار مشخص می شود که چند ساعت بعد از اتمام قرارداد جهت تمدید قرارداد فرصت دارید',
            'type' => 'text',
            'value' => '24',
            'values' => '[]',
            'status' => 'p',
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Setting::where('name','time_overlap_for_bot_de_active')->delete();
    }
}
