<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBrandCategoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_brand_category', function (Blueprint $table) {
            $table->unsignedInteger('brand_id')->index();
            $table->unsignedInteger('category_id')->index();

            $table->foreign('brand_id')->references('id')->on('api_brands')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('api_categories')->onDelete('cascade');
            $table->primary(['brand_id', 'category_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_brand_category');
    }
}
