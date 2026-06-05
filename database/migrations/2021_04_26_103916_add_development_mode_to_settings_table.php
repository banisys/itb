<?php

use Illuminate\Database\Migrations\Migration;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AddDevelopmentModeToSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        DB::table('api_settings')->insert([[
            'name' => 'development-mode',
            'label' => 'حالت دولوپمنت',
            'description' => 'با تعیین این مقدار، آن بخش از سایت که متناسب با این مقدار است، به حالت دولوپمنت در می آید. برای مثال ads برای آگهی ها و all برای همه بخش ها می باشد.',
            'type' => 'text',
            'value' => '', // all, ads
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
        DB::table('api_settings')->where('name', 'development-mode')->delete();
    }
}
