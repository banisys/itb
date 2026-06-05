<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCategoryItTakhfifBannerTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_category_it_takhfif_banner', function (Blueprint $table) {
            $table->unsignedInteger('category_id')->index();
            $table->unsignedInteger('banner_id')->index();

            $table->foreign('category_id')->references('id')->on('api_categories');
            $table->foreign('banner_id')->references('id')->on('api_it_takhfif_banners');

            // primary
            $table->primary(['category_id', 'banner_id']);

            // index
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_category_it_takhfif_banner');
    }
}
