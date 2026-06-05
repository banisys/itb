<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateSearchableProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_searchable_products', function (Blueprint $table) {
            $table->unsignedInteger('id');
            $table->unsignedInteger('category_id');
            $table->unsignedInteger('brand_id');
            $table->string('name');
            $table->string('title')->nullable();
            $table->string('page_title')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('meta_description', 350)->nullable();
            $table->engine = "MyISAM";
        });
        DB::statement('ALTER TABLE wp_api_searchable_products ADD FULLTEXT name_fulltext_index (name)');
        DB::statement('ALTER TABLE wp_api_searchable_products ADD FULLTEXT title_fulltext_index (title)');
        DB::statement('ALTER TABLE wp_api_searchable_products ADD FULLTEXT page_title_fulltext_index (page_title)');
        DB::statement('ALTER TABLE wp_api_searchable_products ADD FULLTEXT meta_description_fulltext_index (meta_description)');
        DB::statement('ALTER TABLE wp_api_searchable_products ADD FULLTEXT meta_keywords_fulltext_index (meta_keywords)');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_searchable_products');
    }
}
