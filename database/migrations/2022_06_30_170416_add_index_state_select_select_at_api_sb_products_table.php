<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class AddIndexStateSelectSelectAtApiSbProductsTable
 */
class AddIndexStateSelectSelectAtApiSbProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_sb_products', function (Blueprint $table) {
            $table->index(['state', 'select', 'select_at']);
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
            $table->dropIndex('wp_api_sb_products_state_select_select_at_index');
        });
    }
}
