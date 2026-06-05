<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class AddLikesToCommentsTable
 */
class AddLikesToCommentsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_comments', function (Blueprint $table) {
            $table->unsignedBigInteger('likes')->default(0);

            // Index
            $table->index('likes');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_comments', function (Blueprint $table) {
            $table->dropColumn('likes');
        });
    }

}


