<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

/**
 * Class ChangeMetaDescriptionSizeInSellersTable
 */
class ChangeNullablesInFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_files', function (Blueprint $table) {
            $table->string('title')->nullable()->change();
            $table->string('alt')->nullable()->change();
            $table->string('link', 1000)->nullable()->change();
            $table->string('link_target', 20)->nullable()->change();
            $table->string('rel')->nullable()->change();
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


