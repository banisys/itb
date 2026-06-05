<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class AddPrimaryKeysToCFieldValueCFieldProductTable
 */
class AddPrimaryKeysToCFieldValueCFieldProductTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_c_field_value_c_field_product', function (Blueprint $table) {
            $table->primary(['c_field_product_id','c_field_value_id'], 'c_field_value_c_field_product_key');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_c_field_value_c_field_product', function (Blueprint $table) {
            $table->dropPrimary();
        });
    }

}
