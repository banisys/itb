<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePricesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_prices', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('product_id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('guaranty_id')->nullable();
            $table->integer('guaranty_duration');
            $table->bigInteger('amount');
            $table->string('description', 450)->nullable();
            $table->string('url', 500)->nullable();
            $table->string('bot_url', 500)->nullable();
            $table->bigInteger('clicks')->default(0);
            $table->string('status', 1)->default('p'); // p: published, u: unpublished
            $table->string('bot_status', 1)->default('p'); // p: pending, a: approved, r: rejected
            $table->smallInteger('updating')->default(0);
            $table->smallInteger('processing')->default(0);
            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('api_products');
            $table->foreign('user_id')->references('id')->on('api_users');
            $table->foreign('guaranty_id')->references('id')->on('api_guaranties');


            // Index
            $table->index('guaranty_duration');
            $table->index('amount');
            $table->index('clicks');
            $table->index('status');
            $table->index('bot_status');
            $table->index('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_prices');
    }
}
