<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIsSalesExpertToRolesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_roles', function (Blueprint $table) {
            $table->tinyInteger('is_sales_expert')->default(0);

            $table->index('is_sales_expert');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_roles', function (Blueprint $table) {
            $table->dropColumn('is_sales_expert');
        });
    }

}
