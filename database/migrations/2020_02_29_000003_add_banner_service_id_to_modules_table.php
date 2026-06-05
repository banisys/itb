<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddBannerServiceIdToModulesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_modules', function (Blueprint $table) {
            $table->unsignedInteger('banner_service_id')->nullable();

            $table->foreign('banner_service_id')->references('id')->on('api_banner_services');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_modules', function (Blueprint $table) {
            $table->dropForeign('wp_api_modules_banner_service_id_foreign');
            $table->dropColumn('banner_service_id');
        });
    }

}


