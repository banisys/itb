<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class IndexPagesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_pages', function (Blueprint $table) {
            $table->index('label');
            $table->index('title');
            $table->index('route_uri');
            $table->index('route_name');
            $table->index('css_class');
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_pages', function (Blueprint $table) {

        });
    }

}
