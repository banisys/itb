<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSellerBranchIdToDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_documents', function (Blueprint $table) {
            $table->unsignedInteger('seller_branch_id')->nullable();
            $table->foreign('seller_branch_id')->references('id')->on('api_seller_branches');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_documents', function (Blueprint $table) {
            $table->dropForeign(['seller_branch_id']);
            $table->dropColumn('seller_branch_id');
        });
    }
}
