<?php


use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;


/**
 * Class CreateSbBotsTable
 */
class CreateSbBotsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_sb_bots', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->integer('max_product_changes_count');
            $table->integer('product_changes_count');
            $table->string('status', 1)->default('d'); // d: disabled, e: enabled
            $table->string('state', 1)->default('c'); // c: crawl, r: review, s: select
            $table->integer('crawl_per_page');
            $table->integer('crawl_current_page');
            $table->integer('total');
            $table->string('crawl_last_status', 50)->nullable();
            $table->string('crawl_last_message')->nullable();
            $table->dateTime('crawl_last_date')->nullable();
            $table->smallInteger('processing')->default(0);
            $table->string('plugin_version', 20)->nullable();

            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('api_users');

            // index
            $table->index('user_id');
            $table->index('status');
            $table->index('state');
            $table->index('processing');
            $table->index('plugin_version');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_sb_bots');
    }

}
