<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCategoryIdToFaqsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_faqs', function (Blueprint $table) {
            $table->unsignedInteger('category_id')->nullable()->after('product_id');

            $table->foreign('category_id')->references('id')->on('api_categories');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_faqs', function (Blueprint $table) {
            $table->dropForeign('wp_api_faqs_category_id_foreign');
            $table->dropColumn('category_id');
        });
    }

}


