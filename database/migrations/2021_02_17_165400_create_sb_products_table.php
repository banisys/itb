<?php


use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;


/**
 * Class CreateSbProductsTable
 */
class CreateSbProductsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_sb_products', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->string('title');
            $table->unsignedInteger('product_id')->nullable();
            $table->unsignedInteger('external_product_id');
            $table->unsignedInteger('regular_price');
            $table->unsignedInteger('sale_price');
            $table->string('status', 2)->default('p'); // pr: permanent rejected, a: approved, tr: temporary rejected, p: pending
            $table->string('state', 1)->default('r'); // r: review, t: thumbnail, s: select, j: join, f: finish
            $table->unsignedInteger('guaranty_id')->nullable();
            $table->unsignedInteger('guaranty_duration')->default(0);
            $table->string('select', 1)->default('u');
            $table->dateTime('select_at')->nullable();
            $table->string('short_description')->nullable();
            $table->smallInteger('is_on_sale')->nullable();
            $table->smallInteger('is_in_stock')->nullable();
            $table->string('permalink', 1024)->nullable();
            $table->text('categories')->nullable();
            $table->string('thumbnail', 1024)->nullable();
            $table->string('thumbnail_filename')->nullable();
            $table->text('images')->nullable();
            $table->text('images_filenames')->nullable();
            $table->text('custom_fields')->nullable();
            $table->text('attributes')->nullable();
            $table->text('variations')->nullable();
            $table->dateTime('crawl_last_date')->nullable();
            $table->smallInteger('processing')->default(0);

            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('api_products');
            $table->foreign('guaranty_id')->references('id')->on('api_guaranties');
            $table->foreign('user_id')->references('id')->on('api_users');

            //index
            $table->index('user_id');
            $table->index('product_id');
            $table->index('external_product_id');
            $table->index('status');
            $table->index('state');
            $table->index('select');
            $table->index('guaranty_id');
            $table->index('select_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_sb_products');
    }

}
