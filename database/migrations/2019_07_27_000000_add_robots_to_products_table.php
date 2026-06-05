<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddRobotsToProductsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_products', function (Blueprint $table) {
            $table->string('robots')->before('created_at')->default('index, follow'); // values: 'index, follow' - 'noindex, follow'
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
            $table->dropColumn('robots');
        });
    }

}
