<?php


use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;


/**
 * Class CreateSbRejectCausesTable
 */
class CreateSbRejectCausesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_sb_reject_causes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('text');
            $table->string('type', 1); //p: permanent, t: temporary
            $table->unsignedInteger('sb_product_id');

            $table->timestamps();

            $table->foreign('sb_product_id')->references('id')->on('api_sb_products');

            // index
            $table->index('sb_product_id');
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_sb_reject_causes');
    }

}
