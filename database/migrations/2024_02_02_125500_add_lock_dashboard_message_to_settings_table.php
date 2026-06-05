<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Setting::create([
            'name' => 'lock.dashboard.message',
            'label' => 'اطلاع رسانی در مورد غیر فعال کردن لاگین',
            'description' => 'متن اطلاع رسانی در مورد غیر فعال کردن لاگین',
            'type' => 'text',
            'value' => 'همراه گرامی، به علت عملیات نگهداری و بروزرسانی سرور از ساعت 17:00 جمعه سیزدهم بهمن 1402 به مدت 48 ساعت امکان ورود به پنل میسر نمی باشد! با تشکر از شکیبایی شما. ',
            'values' => json_encode([]),
            'status' => 'p',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Setting::where('name', 'lock.dashboard.message')->delete();
    }
};
