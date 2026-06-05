<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('api_products', function (Blueprint $table) {
            $table->index(['status', 'visible', 'category_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_products', function (Blueprint $table) {
            $table->dropIndex('wp_api_products_status_visible_category_id_index');
        });
    }

};
