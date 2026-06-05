<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddCostValueToSettingsTable extends Migration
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
            'name' => 'ads.cost',
            'label' => 'هزینه آگهی ویژه',
            'description' => 'هزینه آگهی ویژه',
            'type' => 'text',
            'value' => 15000,
            'values' => '[]',
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
        ], [
            'name' => 'ads.cost-liftup',
            'label' => 'هزینه آگهی آسانسور',
            'description' => 'هزینه آگهی آسانسور',
            'type' => 'text',
            'value' => 10000,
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
        DB::table('api_settings')->where('name', 'ads.cost')->delete();
        DB::table('api_settings')->where('name', 'ads.cost-liftup')->delete();
    }
}
