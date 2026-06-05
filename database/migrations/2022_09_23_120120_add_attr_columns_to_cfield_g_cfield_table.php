<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAttrColumnsToCfieldGCfieldTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_cfield_g_cfield', function (Blueprint $table) {
            $table->string('boolean_zero_equal', 60)->nullable()->after('type');
            $table->string('boolean_one_equal', 60)->nullable()->after('boolean_zero_equal');
            $table->string('string_values_type', 3)->nullable()->after('boolean_one_equal')->default('JG');
            //JD(just default)//D&G(default and general)//JG(just general)
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_cfield_g_cfield', function (Blueprint $table) {
            $table->dropColumn('boolean_zero_equal');
            $table->dropColumn('boolean_one_equal');
            $table->dropColumn('string_values_type');
        });
    }
}
