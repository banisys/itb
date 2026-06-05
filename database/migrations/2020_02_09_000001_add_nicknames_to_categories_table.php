<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNicknamesToCategoriesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_categories', function (Blueprint $table) {
            $table->string('nickname_3')->after('alias')->nullable();
            $table->string('nickname_2')->after('alias')->nullable();
            $table->string('nickname_1')->after('alias')->nullable();

            $table->index('nickname_1');
            $table->index('nickname_2');
            $table->index('nickname_3');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_categories', function (Blueprint $table) {
            $table->dropColumn('nickname_1');
            $table->dropColumn('nickname_2');
            $table->dropColumn('nickname_3');
        });
    }

}


