<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Setting;

class UpdateSellerSmsContentOnSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Setting::where('name', 'prices.violation.1')->update([
            'value' => '<p>همراه محترم آی تی بازار، سلام</p>
                <p>برخی از کالاهای شما به علت ثبت گزارش تخلف کاربران به حالت تعلیق و عدم انتشار در آمده است.</p>
                <p>لطفا نسبت به قیمت گذاری و درج اطلاعات صحیح و به روز اقدام فرمائید.</p>
                <p>در صورت تکرار تخلف این کالاها در مرحله دوم به مدت <b>7</b> روز تعلیق خواهند شد.</p>
                <p>جهت رویت و تصحیح کالاهای مذکور به صفحه
                    <a href="https://www.itbazar.com/seller/violations" class="text-danger" target="_blank"><b>کالای معلق</b></a>
                مراجعه فرمائید.
                </p>'
        ]);
        Setting::where('name', 'prices.violation.2')->update([
            'value' => '<p>همراه محترم آی تی بازار، سلام</p>
                <p>برخی از کالاهای شما به دلیل تخلف در مرحله دوم به مدت <b>7 روز</b> به حالت تعلیق در آمد.</p>
                <p>در صورت تکرار تخلف این کالاها در مرحله سوم به مدت <b>30 روز</b> غیر فعال خواهند شد.</p>
                <p>،لطفا پس از رفع مدت تعلیق، نسبت به درج قیمت به روز و تصحیح کالاهای مذکور</p>
                <p>به صفحه
                    <a href="https://www.itbazar.com/seller/violations" class="text-danger" target="_blank"><b>کالای معلق</b></a>
                مراجعه فرمائید.
                </p>'
        ]);
        Setting::where('name', 'prices.violation.3')->update([
            'value' => '<p>همراه محترم آی تی بازار، سلام</p>
                <p>برخی از کالاهای شما به دلیل تخلف در مرحله سوم به مدت <b>30 روز</b> به حالت تعلیق در آمد.</p>
                <p>در صورت تکرار تخلف این کالاها در مرحله چهارم تا <b>پایان قرارداد فی مابین</b> تعلیق خواهند شد.</p>
                <p>،لطفا پس از رفع مدت تعلیق، نسبت به درج قیمت به روز و تصحیح کالاهای مذکور</p>
                <p>جهت رویت و تصحیح کالاهای مذکور به صفحه
                    <a href="https://www.itbazar.com/seller/violations" class="text-danger" target="_blank"><b>کالای معلق</b></a>
                مراجعه فرمائید.
                </p>'
        ]);

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        //
    }
}
