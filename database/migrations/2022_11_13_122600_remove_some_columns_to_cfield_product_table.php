<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveSomeColumnsToCfieldProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_cfield_product', function (Blueprint $table) {
            $table->dropForeign('wp_api_cfield_product_c_field_value_id_foreign');
            $table->dropColumn('c_field_value_id');
            $table->dropColumn('type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_cfield_product', function (Blueprint $table) {
            $table->string('type', 10)->default('string')->after('product_id');
            $table->integer('c_field_value_id')->unsigned()->after('string_value')->nullable();
            $table->foreign('c_field_value_id')->references('id')->on('api_c_field_values')->onDelete('set null')->onUpdate('cascade');
        });
    }
}
