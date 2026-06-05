<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class AddCreateJoinCheckToSbProductsTable
 */
class AddCreateJoinCheckToSbProductsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_sb_products', function (Blueprint $table) {
            $table->tinyInteger('create_join_check')->default(0);  // 1, 0

            // Index
            $table->index('create_join_check', 'idx_create_join_check');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_sb_products', function (Blueprint $table) {
            $table->dropColumn('create_join_check');
        });
    }

}


