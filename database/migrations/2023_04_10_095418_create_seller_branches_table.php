<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSellerBranchesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_seller_branches', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('seller_id')->nullable();
            $table->string('title', 191);
            $table->string('lat');
            $table->string('lon');
            $table->smallInteger('zoom')->default(12);
            $table->unsignedInteger('ordering')->default(0);
            $table->string('status')->default('w');//w s r a
            $table->string('description', 350)->nullable();
            $table->dateTime('checked_at')->nullable();
            $table->foreign('seller_id')->references('id')->on('api_sellers');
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
        Schema::dropIfExists('api_seller_branches');
    }
}
