<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCreatedByUpdatedByToProductsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_products', function (Blueprint $table) {
            $table->unsignedInteger('created_by')->before('created_at')->default(1);
            $table->unsignedInteger('updated_by')->after('created_by')->default(1);

            $table->foreign('created_by')->references('id')->on('api_users');
            $table->foreign('updated_by')->references('id')->on('api_users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_products', function (Blueprint $table) {
            $table->dropForeign('wp_api_products_created_by_foreign');
            $table->dropForeign('wp_api_products_updated_by_foreign');
            $table->dropColumn('created_by');
            $table->dropColumn('updated_by');
        });
    }

}
