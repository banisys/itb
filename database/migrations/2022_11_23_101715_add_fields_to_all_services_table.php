<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToAllServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_membership_services', function (Blueprint $table) {
            $table->unsignedInteger('sales_expert_id')->nullable();
            $table->foreign('sales_expert_id','api_membership_services_sales_expert_id')->references('id')->on('api_users');
        });
        Schema::table('api_it_takhfif_services', function (Blueprint $table) {
            $table->unsignedInteger('sales_expert_id')->nullable();
            $table->foreign('sales_expert_id','api_it_takhfif_services_sales_expert_id')->references('id')->on('api_users');
        });
        Schema::table('api_banner_services', function (Blueprint $table) {
            $table->unsignedInteger('sales_expert_id')->nullable();
            $table->foreign('sales_expert_id','api_banner_services_sales_expert_id')->references('id')->on('api_users');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_membership_services', function (Blueprint $table) {
            $table->dropForeign('api_membership_services_sales_expert_id');
            $table->dropColumn('sales_expert_id');
        });
        Schema::table('api_it_takhfif_services', function (Blueprint $table) {
            $table->dropForeign('api_it_takhfif_services_sales_expert_id');
            $table->dropColumn('sales_expert_id');
        });
        Schema::table('api_banner_services', function (Blueprint $table) {
            $table->dropForeign('api_banner_services_sales_expert_id');
            $table->dropColumn('sales_expert_id');
        });
    }
}
