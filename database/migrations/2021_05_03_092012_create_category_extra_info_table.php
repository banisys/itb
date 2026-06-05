<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CreateCategoryExtraInfoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_category_extra_info', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('category_id');
            $table->string('title_placeholder');
            $table->string('description_placeholder');
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('api_categories');
        });

        $categories = DB::table('api_categories')->get();
        foreach($categories as $category) {
            DB::table('api_category_extra_info')->insert([
                'category_id' => $category->id,
                'title_placeholder' => 'عنوان مناسب آگهی خود را وارد نمائید.',
                'description_placeholder' => 'توضیحات مرتبط با محصول خود را وارد نمائید.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_category_extra_info');
    }
}
