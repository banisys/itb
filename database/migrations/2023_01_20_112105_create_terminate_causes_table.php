<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateTerminateCausesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_terminate_causes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title',100);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
        DB::table('api_terminate_causes')->insert([
            ['title' => 'عدم ساخت بموقع کالا'],
            ['title' => 'عدم بازخورد مناسب'],
            ['title' => 'انحلال مجموعه'],
            ['title' => 'عدم امکان همکاری از جانب آی تی بازار'],
            ['title' => 'مشکلات مالی'],
            ['title' => 'عدم بارگزاری مدارک'],
            ['title' => 'سایر موارد']
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_terminate_causes');
    }
}
