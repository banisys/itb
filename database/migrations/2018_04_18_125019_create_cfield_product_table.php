<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCfieldProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_cfield_product', function (Blueprint $table) {
            $table->unsignedInteger('cfield_id')->index();
            $table->unsignedInteger('product_id')->index();
            $table->string('value');
            $table->timestamps();

            $table->foreign('cfield_id')->references('id')->on('api_cfields')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('api_products')->onDelete('cascade');
            $table->primary(['cfield_id', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_cfield_product');
    }
}
