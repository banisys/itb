<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUnitIdMainValueToCfieldProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_cfield_product', function (Blueprint $table) {
            $table->unsignedInteger('unit_id')->nullable()->after('product_id');
            $table->foreign('unit_id')->references('id')->on('api_units')->onDelete('set null')->onUpdate('cascade');
            $table->decimal('unit_value',64,15)->unsigned()->nullable()->after('unit_id');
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
            $table->dropForeign(['unit_id']);
            $table->dropColumn('unit_id');
            $table->dropColumn('unit_value');
        });
    }
}
