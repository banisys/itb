<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTextColumnsToVarcharColumnsInAdsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_ads', function (Blueprint $table) {
            $table->string('comment', 150)->change();
            $table->string('sell_reason', 150)->change();
            $table->string('description', 1000)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_ads', function (Blueprint $table) {
            $table->text('comment')->change();
            $table->text('sell_reason')->change();
            $table->text('description')->change();
        });
    }
}
