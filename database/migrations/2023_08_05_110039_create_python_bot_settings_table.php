<?php

use App\Models\PythonBotSetting;
use App\Models\Setting;
use Carbon\Carbon;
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
        Schema::create('api_python_bot_settings', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('label');
            $table->string('description', 500)->nullable();
            $table->string('type', 1)->default('s'); //a => array , s => string, p => percentage,
            $table->string('value',);
            $table->string('status', 1)->default('p'); // p, u
            $table->timestamps();
        });

        Setting::whereIn('name', ['site_reader_filter_links'])->delete();

        $now = Carbon::now();
        $importData = [
            [
                'name' => 'site_reader_filter_links',
                'label' => 'فیلتر لینک هایی که شامل عبارات مشخص شده هستند',
                'value' => '.js,.css,.woff,.woff2,.woff3,.woff4,.woff5,.ttf,tel:,mailto:,javascript:,#,None',
                'type' => 's',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'force_seller_percent_for_crawler',
                'label' => 'سهم فروشگاه های فورس در صف کراول',
                'type' => 'p',
                'value' => 20,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'under_ten_products_percent_for_crawler',
                'label' => 'سهم فروشگاه های دارای تعداد محصولات کم (زیر ده محصول) در صف کراول',
                'type' => 'p',
                'value' => 20,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'minimum_python_product_pending_count',
                'label' => 'حداقل تعداد کالای رباتی در جریان',
                'type' => 's',
                'value' => 20,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'minimum_python_product_linked_count',
                'label' => 'حداقل تعداد کالای ساخته شده قرارداد قبلی',
                'value' => 20,
                'type' => 's',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'minimum_python_product_pending_count',
                'label' => 'حداقل کالای در جریان',
                'type' => 's',
                'value' => 20,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'limit_products_count',
                'label' => 'حداکثر کالای رباتی که اپراتور می تواند در جریان داشته باشد',
                'type' => 's',
                'value' => 10,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'product_limit_message',
                'label' => 'پیام محدویت ارجاع کالای رباتی به اپراتور',
                'value' => 'پیام محدویت ارجاع کالای رباتی به اپراتور',
                'type' => 's',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'product_attach_message',
                'label' => 'پیام ارجاع موفقیت آمیز کالای رباتی به اپراتور',
                'value' => "پیام ارجاع موفقیت آمیز کالای رباتی به اپراتور",
                'type' => 's',
                'created_at' => $now,
                'updated_at' => $now
            ],

        ];
        DB::table('api_python_bot_settings')->insert($importData);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_python_bot_settings');
    }
};
