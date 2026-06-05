<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexToApiSbProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_sb_products', function (Blueprint $table) {
            $table->index(['processing','status','state','thumbnail_filename'],'process');
            $table->index(['processing','updated_at'],'process_updated_at');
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
            $table->dropIndex('process');
            $table->dropIndex('process_updated_at');
        });
    }
}
