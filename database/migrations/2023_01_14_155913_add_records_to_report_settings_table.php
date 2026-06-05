<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class AddRecordsToReportSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        $now = Carbon::now();
        DB::table('api_report_settings')->insert([
            [
                'title' => 'category_products_count',
                'status' => true,
                'label' => 'حداقل تعداد کالاهای دسته بندی',
                'description' => 'حداقل تعداد کالاهای دسته بندی به کل کالاها. (جهت محاسبه در دسته بندی فروش)',
                'unit' => 's',
                'type' => 's',
                'value' => 5,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'title' => 'category_products_ratio_to_all_products_count',
                'status' => true,
                'label' => 'نسبت تعداد کالاهای دسته بندی به تعداد کل کالاها',
                'description' => 'نسبت تعداد کالاهای دسته بندی به تعداد کل کالاها فروشگاه (جهت محاسبه در دسته بندی فروش)',
                'unit' => 's',
                'type' => 's',
                'value' => 10,
                'created_at' => $now,
                'updated_at' => $now
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        DB::table('api_report_settings')->whereIn('title',[
            'category_products_count',
            'category_products_ratio_to_all_products_count'
        ])->delete();
    }
}
