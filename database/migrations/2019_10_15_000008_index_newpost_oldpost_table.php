<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class IndexNewpostOldpostTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_newpost_oldpost', function (Blueprint $table) {
            $table->index('old_id');
            $table->index('new_id');
        });
    }



    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_newpost_oldpost', function (Blueprint $table) {

        });
    }

}
