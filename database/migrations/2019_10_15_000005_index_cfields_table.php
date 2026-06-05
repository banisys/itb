<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class IndexCfieldsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_cfields', function (Blueprint $table) {
            $table->index('label');
            $table->index('name');
            $table->index('type');
            $table->index('unit');
            $table->index('status');
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_cfields', function (Blueprint $table) {

        });
    }

}
