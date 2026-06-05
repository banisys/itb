<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class RenameCostUrgentToCostLiftup extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        DB::table('api_settings')
            ->where('name', 'ads.cost-urgent')
            ->update([
                'name' => 'ads.cost-liftup',
                'label' => 'هزینه آگهی آسانسور',
                'description' => 'هزینه آگهی آسانسور',
                'updated_at' => Carbon::now(),
            ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        DB::table('api_settings')
            ->where('name', 'ads.cost-liftup')
            ->update([
                'name' => 'ads.cost-urgent',
                'label' => 'هزینه آگهی فوری',
                'description' => 'هزینه آگهی فوری',
                'updated_at' => Carbon::now(),
            ]);
    }
}
