<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('api_python_bots', function (Blueprint $table) {
            $table->string('price_decimal_separator',10)->nullable();
        });
        Schema::table('api_python_bot_products', function (Blueprint $table) {
            $table->string('status',2)->default('p')->change();
        });

        Schema::table('api_python_bot_reject_causes', function (Blueprint $table) {
            $table->string('type',2)->change();
            $table->string('status',2)->default('p')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_python_bots', function (Blueprint $table) {
            $table->dropColumn('price_decimal_separator');
            $table->string('status',1)->default('p')->change();
        });
        Schema::table('api_python_bot_products', function (Blueprint $table) {
            $table->string('status',1)->default('p')->change();
        });
    }
};
