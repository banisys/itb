<?php

use App\Models\PythonBotSelectorType;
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
        Schema::create('api_python_bot_selector_types', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title',30);
            $table->string('fa_title',50);
            $table->string('status',1)->default('u'); // p => publish , u => unpublish
            $table->timestamps();
        });
        $now = Carbon::now()->format('Y-m-d H:i:s');
        $data = [
            ['title' => 'title','fa_title' => 'عنوان','created_at' => $now,'updated_at' => $now],
            ['title' => 'price','fa_title' => 'قیمت','created_at' => $now,'updated_at' => $now],
            ['title' => 'discounted_price','fa_title' => 'قیمت با تخفیف','created_at' => $now,'updated_at' => $now],
            ['title' => 'thumbnail_url','fa_title' => 'آدرس تصویر شاخص','created_at' => $now,'updated_at' => $now],
            ['title' => 'image_url','fa_title' => 'آدرس تصویر اصلی','created_at' => $now,'updated_at' => $now],
            ['title' => 'description','fa_title' => 'توضیحات','created_at' => $now,'updated_at' => $now]
        ];

        DB::table('api_python_bot_selector_types')->insert($data);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_python_bot_selector_types');
    }
};
