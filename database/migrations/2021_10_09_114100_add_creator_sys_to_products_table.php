<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class AddCreatorSysToProductsTable
 */
class AddCreatorSysToProductsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_products', function (Blueprint $table) {
            $table->string('creator_sys', 3)->default('MAN');  // MAN, SB

            // Index
            $table->index('creator_sys', 'idx_creator_sys');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_products', function (Blueprint $table) {
            $table->dropColumn('creator_sys');
        });
    }

}


