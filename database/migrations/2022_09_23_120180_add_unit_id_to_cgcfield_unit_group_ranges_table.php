<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUnitIdToCgcfieldUnitGroupRangesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_cgcfield_unit_group_ranges', function (Blueprint $table) {
            $table->unsignedInteger('unit_id')->nullable()->after('id');
            $table->foreign('unit_id')->references('id')->on('api_units')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_cgcfield_unit_group_ranges', function (Blueprint $table) {
            $table->dropForeign('wp_api_cgcfield_unit_group_ranges_unit_id_foreign');
            $table->dropColumn('unit_id');
        });
    }
}
