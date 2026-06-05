<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTopBannersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_top_banners', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title',60)->nullable();
            $table->string('link',200)->nullable();
            $table->string('alt',200)->nullable();
            $table->string('back_color',500)->default('#ffffff');
            $table->string('status',1)->default('u'); // [u => unchecked, s => suspend , p => publish]
            $table->string('desktop_jpg_url')->nullable();
            $table->string('mobile_jpg_url')->nullable();
            $table->string('desktop_webp_url')->nullable();
            $table->string('mobile_webp_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_top_banners');
    }
}
