<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRtlToCFieldValuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_c_field_values', function (Blueprint $table) {
            $table->boolean('rtl')->default(0);
            $table->index('rtl');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_c_field_values', function (Blueprint $table) {
            $table->dropColumn('rtl');
        });
    }
}
