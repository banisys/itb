<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class CreateProductDescriptionsTable
 */
class CreateProductDescriptionsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_product_descriptions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('product_id');
            $table->longText('description')->nullable();
            $table->longText('pics_description')->nullable();
            $table->timestamps();

            // Foreign
            $table->foreign('product_id', 'fnk_product_id')->references('id')->on('api_products');

            // Index
            $table->index('product_id', 'idx_product_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_product_descriptions');
    }

}
