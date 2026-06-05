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
                'name' => 'app.version',
                'label' => 'ورژن اپلیکیشن',
                'description' => 'در صورتی که این عدد بزرگتر از ورژن اپلیکیشن باشد در اپلیکیشن پیام بروزرسانی نمایش داده می شود.',
                'type' => 'text',
                'value' => '1.1.2.11',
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
