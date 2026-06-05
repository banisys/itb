<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSellerBranchLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_seller_branch_logs', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('seller_branch_id')->nullable();
            $table->string('title', 191);
            $table->string('lat');
            $table->string('lon');
            $table->smallInteger('zoom')->default(12);
            $table->unsignedInteger('ordering')->default(0);
            $table->string('status')->default('w');//w s r a
            $table->string('description', 350)->nullable();
            $table->dateTime('checked_at')->nullable();
            $table->foreign('seller_branch_id')->references('id')->on('api_seller_branches');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_seller_branch_logs');
    }
}
