<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class CreateSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_settings', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('label');
            $table->string('description', 500)->nullable();
            $table->string('type', 20);
            $table->string('value');
            $table->text('values');
            $table->string('status', 1)->default('p'); // p, u
            $table->timestamps();
        });

        $this->populate();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_settings');
    }

    /**
     * @return void
     */
    protected function populate(): void
    {
        $now = Carbon::now();
        DB::table('api_settings')->insert([
            [
                'name' => 'testmode',
                'label' => 'مد تست',
                'type' => 'text',
                'value' => '1',
                'values' => '[]',
                'description' => 'این حالت فقط برای تست استفاده می شود.',
                'status' => 'u',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'version',
                'label' => 'ورژن',
                'type' => 'text',
                'value' => '1.1.4',
                'values' => '[]',
                'description' => 'ورژن',
                'status' => 'u',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'back.perpage',
                'label' => 'تعداد آیتم های لیست در نمای ادمین',
                'type' => 'text',
                'value' => '20',
                'values' => '[]',
                'description' => 'تعداد آیتم های لیست قابل مشاهده در هر صفحه در نمای ادمین',
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'front.perpage',
                'label' => 'تعداد آیتم های لیست در نمای سایت',
                'type' => 'text',
                'value' => '20',
                'values' => '[]',
                'description' => 'تعداد آیتم های لیست قابل مشاهده در هر صفحه در نمای سایت',
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'cdn.url',
                'label' => 'آدرس وب CDN',
                'type' => 'text',
                'value' => 'http://127.0.0.1/projects/itbazar.com/products/',
                'values' => '[]',
                'description' => 'آدرس وب مسیر CDN برای ذخیره سازی تصاویر و فایل های استاتیک',
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'cdn.path',
                'label' => 'مسیر CDN',
                'type' => 'text',
                'value' => '',
                'values' => '[]',
                'description' => 'مسیر CDN برای ذخیره سازی تصاویر و فایل های استاتیک',
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'sitemap.chunk',
                'label' => 'تعداد لینک ها در نقشه سایت',
                'type' => 'text',
                'value' => '1000',
                'values' => '[]',
                'description' => 'تعداد لینک هایی که در یک فایل نقشه سایت باید جای بگیرد.',
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'cachetime.sitemap',
                'label' => 'مدت زمان کش نقشه سایت',
                'type' => 'text',
                'value' => '60',
                'values' => '[]',
                'description' => 'مدت زمان کش فایل نقشه سایت بر حسب دقیقه',
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'cachetime.module',
                'label' => 'مدت زمان کش ماژول ها',
                'type' => 'text',
                'value' => '1440',
                'values' => '[]',
                'description' => 'مدت زمان کش ماژول ها بر حسب دقیقه',
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'cachetime.page',
                'label' => 'مدت زمان کش صفحات',
                'type' => 'text',
                'value' => '360',
                'values' => '[]',
                'description' => 'مدت زمان کش محتویات صفحات بر حسب دقیقه',
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'cachetime.price',
                'label' => 'مدت زمان کش قیمت ها',
                'type' => 'text',
                'value' => '1',
                'values' => '[]',
                'description' => 'مدت زمان کش قیمت ها بر حسب دقیقه',
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'bot.status',
                'label' => 'وضعیت روبات ها',
                'type' => 'list',
                'value' => '1',
                'values' => '[0,1]',
                'description' => 'وضعیت فعالیت روبات های قیمت خوان فروشندگان',
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'bot.period',
                'label' => 'دوره زمانی فعالیت روبات ها',
                'type' => 'text',
                'value' => '60',
                'values' => '[]',
                'description' => 'دوره زمانی انجام عملیات بروزرسانی قیمت ها توسط روبات ها برحسب دقیقه',
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'prices.period',
                'label' => 'حداقل فاصله زمانی بروزرسانی قیمت ها',
                'type' => 'text',
                'value' => '15',
                'values' => '[]',
                'description' => 'قیمت هایی که از آخرین بروزرسانی آنها به اندازه مدت زمان تعیین شده در زیر بر حسب دقیقه، نگذشته باشد به رنگ سبز نمایش داده می شوند. قیمت های سبز را نمی توان بروزرسانی کرد.',
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'prices.warning',
                'label' => 'مدت زمان زرد شدن قیمت ها',
                'type' => 'text',
                'value' => '60',
                'values' => '[]',
                'description' => 'قیمت هایی که از آخرین بروزرسانی آنها به اندازه مدت زمان تعیین شده در زیر بر حسب دقیقه، نگذشته باشد به رنگ زرد نمایش داده می شوند و پس از آن به رنگ قرمز در می آیند. قیمت های زرد و قرمز را می توان بروزرسانی کرد.',
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'prices.count',
                'label' => 'تعداد پیش فرض کالاهای فروشنده',
                'type' => 'text',
                'value' => '300',
                'values' => '[]',
                'description' => 'تعداد پیش فرض کالاهایی که هر فروشنده می تواند قیمت گذاری کند. این تعداد، برای هر فروشنده بسته به سرویس عضویتی که خریداری کرده، قابل تغییر است.',
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
