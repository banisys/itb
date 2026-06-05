<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddActiveAmountToBannerServicesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_banner_services', function (Blueprint $table) {
            $table->unsignedInteger('amount');
            $table->boolean('active')->default(false);  //1, 0

            $table->index('active');
            $table->index('amount');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_banner_services', function (Blueprint $table) {
            $table->dropColumn('amount');
            $table->dropColumn('active');
        });
    }

}


