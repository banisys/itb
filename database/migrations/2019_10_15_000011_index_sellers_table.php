<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class IndexSellersTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_sellers', function (Blueprint $table) {
            $table->index('prices_count');
            $table->index('manager_email');
            $table->index('manager_gender');
            $table->index('website');
            $table->index('tel');
            $table->index('fax');
            $table->index('telegram');
            $table->index('linkedin');
            $table->index('instagram');
            $table->index('clicks_update');
            $table->index('clicks');
            $table->index('page_title');
            $table->index('meta_keywords');
            $table->index('negative_score');
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_sellers', function (Blueprint $table) {

        });
    }

}
