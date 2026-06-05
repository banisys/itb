<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class AlterCfieldProductTable1
 */
class AlterCfieldProductTable1 extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_cfield_product', function (Blueprint $table) {
            $table->dropColumn('created_at');
            $table->dropColumn('updated_at');

            $table->unsignedInteger('g_cfield_id');
            $table->smallInteger('value_rtl')->default(0);
            $table->smallInteger('shortvalue_rtl')->default(0);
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
            $table->dropColumn('g_cfield_id');
            $table->dropColumn('value_rtl');
            $table->dropColumn('shortvalue_rtl');
            $table->timestamps();
        });
    }

}
