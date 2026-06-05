<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddFulltextIndexToProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_products', function (Blueprint $table) {
            $prefix = config()->get('database.connections.mysql.prefix');
            DB::statement('ALTER TABLE '.$prefix.'api_products ADD FULLTEXT '.$prefix.'api_products_name_fulltext_index (name)');
            DB::statement('ALTER TABLE '.$prefix.'api_products ADD FULLTEXT '.$prefix.'api_products_title_fulltext_index (title)');
            DB::statement('ALTER TABLE '.$prefix.'api_products ADD FULLTEXT '.$prefix.'api_products_page_title_fulltext_index (page_title)');
            DB::statement('ALTER TABLE '.$prefix.'api_products ADD FULLTEXT '.$prefix.'api_products_meta_description_fulltext_index (meta_description)');
            DB::statement('ALTER TABLE '.$prefix.'api_products ADD FULLTEXT '.$prefix.'api_products_meta_keywords_fulltext_index (meta_keywords)');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_products', function (Blueprint $table) {
            $table->dropIndex(['name_fulltext']);
            $table->dropIndex(['title_fulltext']);
            $table->dropIndex(['page_title_fulltext']);
            $table->dropIndex(['meta_description_fulltext']);
            $table->dropIndex(['meta_keywords_fulltext']);
        });
    }
}
