<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class CreateCustomLogsTable
 */
class CreateCustomLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_custom_logs', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('api_users')->onDelete('cascade');
            $table->unsignedInteger('loggable_id');
            $table->string('loggable_type', 30);
            $table->string('event',20);
            $table->text('old_data')->nullable();
            $table->text('new_data')->nullable();
            $table->timestamps();

            $table->engine = "MyISAM";
        });

        Setting::create([
            'name' => 'sub_day_for_delete_price_crawler_logs',
            'label' => 'تعداد روز مدنظر جهت نگه داری لاگ ارورهای ربات قیمت خوان',
            'description' => 'با تنظیم این مقدار مشخص میکنید که ارور های ربات قیمت خوان چند روز نگه داری شود',
            'type' => 'text',
            'value' => 7,
            'status' => 'p'
        ]);
        Setting::create([
            'name' => 'sub_day_for_delete_custom_logs',
            'label' => 'تعداد روز مدنظر جهت نگه داری تاریخچه عملیات ',
            'description' => 'با تنظیم این مقدار مشخص میکنید که تاریخچه تغییرات جداول چند روز نگه داری شود',
            'type' => 'text',
            'value' => 30,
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
        Schema::dropIfExists('api_custom_logs');

        Setting::whereIn('name',['sub_day_for_delete_price_crawler_logs','sub_day_for_delete_custom_logs'])->delete();
    }

}
