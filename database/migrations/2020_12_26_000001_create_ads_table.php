<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_ads', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('category_id')->nullable(); // mobile: mobile - tablet - laptop ....
            $table->unsignedInteger('brand_id')->nullable();
            $table->string('brand_name')->nullable();
            $table->unsignedInteger('product_id')->nullable();
            $table->string('product_name')->nullable();
            $table->string('title')->nullable();
            // * Custom Fields => cfields table
            $table->unsignedInteger('district_id')->nullable();
            // * Gallery => files table
            $table->unsignedInteger('guaranty')->default(0);
            $table->string('ad_type')->nullable(); // buy | exchange | sell
            $table->string('price_type')->nullable(); // price | deal
            $table->unsignedInteger('price')->nullable();
            $table->string('genuineness')->nullable(); // original | fake
            $table->boolean('liftup')->default(0);
            $table->boolean('special')->default(0);
            $table->string('sold')->default('u'); // sold | unsold
            $table->string('product_condition')->nullable(); // new | used
             // pending | confirmed | rejected
            $table->string('status_confirm')->default('p');
             // published | unpublished | draft | expired | removed | gone:410
            $table->string('status')->default('d');
            $table->text('comment')->nullable();
            $table->text('sell_reason')->nullable();
            $table->text('description')->nullable();
            $table->string('mobile', 10);
            $table->string('link')->nullable(); // if having panel
            $table->time('can_answer_from')->nullable();
            $table->time('can_answer_to')->nullable();
            $table->float('ad_rank')->default(0);
            $table->timestamp('publish_date')->nullable();
            $table->timestamp('special_expiration_date')->nullable();
            $table->timestamp('ad_expiration_date')->nullable();
            // * Tags => tags table
            // * Reports => messages table
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('api_users');
            $table->foreign('category_id')->references('id')->on('api_categories');
            $table->foreign('brand_id')->references('id')->on('api_brands');
            $table->foreign('product_id')->references('id')->on('api_products');
            $table->foreign('district_id')->references('id')->on('api_districts');
            $table->foreign('parent_id')->references('id')->on('api_ads');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_ads');
    }
}
