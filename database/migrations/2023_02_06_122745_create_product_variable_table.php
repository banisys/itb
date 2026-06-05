<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductVariableTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('api_product_variable', function (Blueprint $table) {
            $table->unsignedInteger('product_id')->index();
            $table->unsignedInteger('pvg_id')->index();
            $table->string('value',191);
            $table->string('color',10)->nullable();
            $table->foreign('product_id')->references('id')->on('api_products')->onDelete('cascade');
            $table->foreign('pvg_id')->references('id')->on('api_product_variable_groups')->onDelete('cascade');
            $table->primary(['product_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('api_product_variable');
    }
}
