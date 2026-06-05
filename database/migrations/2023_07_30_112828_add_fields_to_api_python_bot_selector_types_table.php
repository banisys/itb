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
        Schema::table('api_python_bot_selector_types', function (Blueprint $table) {
            $table->boolean('is_int')->default(false);
            $table->boolean('check_currency')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_python_bot_selector_types', function (Blueprint $table) {
            $table->dropColumn('is_int');
            $table->dropColumn('check_currency');
        });
    }
};
