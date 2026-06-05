<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Setting::create([
           'name' => 'product_updated_delay_days',
            'label' => 'مهلت ویرایش محصول (روز)',
            'description' => 'با تنظیم این مقدار مشخص می شود که چند روز پس از ایجاد محصول شخص ایجاد کننده می تواند آن محصول را ویرایش نماید',
            'value' => 10
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Setting::where('name','product_updated_delay_days')->delete();
    }
};
