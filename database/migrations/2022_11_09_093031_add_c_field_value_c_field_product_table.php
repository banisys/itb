<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCFieldValueCFieldProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_c_field_value_c_field_product', function (Blueprint $table) {
            $table->integer('c_field_value_id')->unsigned();
            $table->integer('c_field_product_id')->unsigned();
            $table->foreign('c_field_value_id')->references('id')->on('api_c_field_values');//No delete or update dependencies
            $table->foreign('c_field_product_id')->references('id')->on('api_cfield_product')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_c_field_value_c_field_product');
    }
}
