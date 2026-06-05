<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAttrColumnsToCfieldProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_cfield_product', function (Blueprint $table) {
            $table->string('type', 10)->default('string')->after('product_id');
            $table->string('string_value', 256)->nullable()->after('type');
            $table->integer('c_field_value_id')->unsigned()->after('string_value')->nullable();
            $table->foreign('c_field_value_id')->references('id')->on('api_c_field_values')->onDelete('set null')->onUpdate('cascade');
            $table->boolean('boolean_status')->nullable()->after('c_field_value_id');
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
            $table->dropForeign(['c_field_value_id']);
            $table->dropColumn('c_field_value_id');
            $table->dropColumn('string_value');
            $table->dropColumn('boolean_status');
            $table->dropColumn('type');
        });
    }
}
