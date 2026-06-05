<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateReportSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_report_settings', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title',60);
            $table->string('label',100);
            $table->text('description',1000)->nullable();
            $table->string('model')->nullable();
            $table->string('selection')->nullable();
            $table->string('unit',1)->nullable(); // v => voip, s => sales , t => technical
            $table->string('type',1)->nullable(); // a => array, s => string
            $table->text('value',1000)->nullable();
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
        $now = Carbon::now()->format('Y-m-d H:i:s');
        DB::table('api_report_settings')->insert([
           [
               'type' => 'a',
               'unit' => 't',
               'title' => 'custom_users',
               'label' => 'کارشناسان فنی منتخب',
               'model' => '\App\User',
               'selection' => 'name,id',
               'description' => 'این تنظیمات مشخص می کند که کدام کارشناسان فنی در بخش گزارشات فیلتر شود',
               'created_at' => $now,
               'updated_at' => $now
           ],
            [
                'type' => 'a',
                'unit' => 's',
                'title' => 'custom_users',
                'label' => 'کارشناسان فروش منتخب',
                'model' => '\App\User',
                'selection' => 'name,id',
                'description' => 'این تنظیمات مشخص می کند که کدام کارشناسان فروش در بخش گزارشات فیلتر شود',
                'created_at' => $now,
                'updated_at' => $now
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_report_settings');
    }
}
