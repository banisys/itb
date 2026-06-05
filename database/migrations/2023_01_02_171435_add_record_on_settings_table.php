<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

class AddRecordOnSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Setting::create([
            'name' => 'sub_month_for_suspend_store',
            'label' => 'تعداد ماه مدنظر برای ارجاع فروشگاه به کارشناسان فروش',
            'description' => 'با تنظیم این مقدار مشخص می کنیم که در زمان ارجاع توجه شود که از چند ماه قبل فروشگاه قرارداد فعالی نداشته',
            'type' => 'array',
            'value' => 4,
            'status' => 'p'
        ]);
        Setting::create([
            'name' => 'sub_days_for_assign_free_stores',
            'label' => 'تعداد روز مدنظر برای ارجاع فروشگاه به کارشناسان فروش',
            'description' => 'با تنظیم این مقدار مشخص می کنیم که در زمان ارجاع توجه شود که از چند روز قبل فروشگاه به کارشناسی ارجاع نشده',
            'type' => 'array',
            'value' => 4,
            'status' => 'p'
        ]);
        Setting::create([
            'name' => 'minimum_sales_expert_count_for_suspend_store',
            'label' => 'حداقل تعداد ارتباط فروشگاه با کارشناسان فروشگاه به سبد Pause',
            'description' => 'با تنظیم این مقدار مشخص می کنیم که در زمان ارجاع توجه شود که فروشگاه با چند کارشناس فروش ارتباط داشته (در صورت بیشتر بودن تعداد واقعی از این مقدار فروشگاه به سبد Pause ارجاع داده می شود)',
            'type' => 'array',
            'value' => 4,
            'status' => 'p'
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Setting::whereTitle('sub_month_for_suspend_store')->delete();
        Setting::whereTitle('sub_days_for_assign_free_stores')->delete();
    }
}
