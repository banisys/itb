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
                'name' => 'app.categories.home',
                'label' => 'کتگوری های صفحه اصلی اپلیکیشن',
                'description' => 'کتگوری های منتخب که لینک آنها در صفحه اصلی اپلیکیشن قرار میگیرد.',
                'type' => 'text',
                'value' => json_encode([[2, 46, 28, 38], [30, 33, 155], [64, 391, 50, 51]]),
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
