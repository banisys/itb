<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAttrLogsToCfieldGCfieldTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_cfield_g_cfield', function (Blueprint $table) {
            $table->string('attr_logs', 1280)->nullable();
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
            $table->dropColumn('attr_logs');
        });
    }
}
