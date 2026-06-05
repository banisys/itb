<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('api_settings', function (Blueprint $table) {
            Setting::create([
                'name' => 'app.version.show',
                'label' => 'اطلاع رسانی در مورد نسخه جدید در اپلیکیشن',
                'description' => 'در صورتی که نسخه جدیدی از اپلیکیشن در دسترس باشد در اپلیکیشن به کاربر اعلام شود.',
                'type' => 'text',
                'value' => '0',
                'values' => json_encode([]),
                'status' => 'p',
            ]);

            Setting::create([
                'name' => 'app.version.update',
                'label' => 'اجبار کاربر به بروزرسانی اپلیکیشن',
                'description' => 'در صورتی که نسخه جدیدی از اپلیکیشن در دسترس باشد کاربر را مجبور به بروزرسانی کند.',
                'type' => 'text',
                'value' => '0',
                'values' => json_encode([]),
                'status' => 'p',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_settings', function (Blueprint $table) {

        });
    }
};
