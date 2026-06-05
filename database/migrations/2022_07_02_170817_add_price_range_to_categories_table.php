<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPriceRangeToCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_categories', function (Blueprint $table) {
            $table->unsignedBigInteger('max_amount')->nullable();
            $table->unsignedBigInteger('min_amount')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_categories', function (Blueprint $table) {
            $table->dropColumn('max_amount');
            $table->dropColumn('min_amount');
        });
    }
}
