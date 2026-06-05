<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddGenderToCrmFilesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_crm_files', function (Blueprint $table) {
            $table->string('user_gender', 6)->nullable();
            $table->string('manager_gender', 6)->nullable();

            $table->index('user_gender');
            $table->index('manager_gender');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_crm_files', function (Blueprint $table) {
            $table->dropColumn('user_gender');
            $table->dropColumn('manager_gender');
        });
    }

}


