<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveKeyToCfieldProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_cfield_product', function (Blueprint $table) {
            $table->dropPrimary(['cfield_id','product_id', 'g_cfield_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_cfield_product', function (Blueprint $table) {
            $table->primary(['cfield_id', 'product_id', 'g_cfield_id']);
        });
    }
}
