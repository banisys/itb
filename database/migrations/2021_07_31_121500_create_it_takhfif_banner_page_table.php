<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateItTakhfifBannerPageTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_it_takhfif_banner_page', function (Blueprint $table) {
            $table->unsignedInteger('page_id')->index();
            $table->unsignedInteger('banner_id')->index();

            $table->foreign('page_id')->references('id')->on('api_pages');
            $table->foreign('banner_id')->references('id')->on('api_it_takhfif_banners');

            // primary
            $table->primary(['page_id', 'banner_id']);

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
        Schema::dropIfExists('api_it_takhfif_banner_page');
    }
}
