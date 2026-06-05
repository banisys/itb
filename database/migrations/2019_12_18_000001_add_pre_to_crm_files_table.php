<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPreToCrmFilesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_crm_files', function (Blueprint $table) {
            $table->string('pre_tel', 3)->nullable()->after('tel');
            $table->string('pre_fax', 3)->nullable()->after('fax');

            $table->index('pre_tel');
            $table->index('pre_fax');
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
            $table->dropColumn('pre_tel');
            $table->dropColumn('pre_fax');
        });
    }

}


