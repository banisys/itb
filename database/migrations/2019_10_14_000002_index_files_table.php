<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class IndexFilesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_files', function (Blueprint $table) {
            $table->index('path');
            $table->index('title');
            $table->index('alt');
            $table->index('link_target');
            $table->index('ordering');
            $table->index('rel');
            $table->index('created_at');
            $table->index('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_files', function (Blueprint $table) {

        });
    }

}
