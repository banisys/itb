<?php


use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;


/**
 * Class CreateSbCategoryProductTable
 */
class CreateSbCategoryProductTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_sb_category_product', function (Blueprint $table) {
            $table->unsignedInteger('sb_category_id');
            $table->unsignedInteger('sb_product_id');

            $table->foreign('sb_category_id')->references('id')->on('api_sb_categories');
            $table->foreign('sb_product_id')->references('id')->on('api_sb_products');

            // index
            $table->index('sb_category_id');
            $table->index('sb_product_id');

            $table->primary(['sb_category_id', 'sb_product_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_sb_category_product');
    }

}
