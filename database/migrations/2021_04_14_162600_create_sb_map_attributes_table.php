<?php


use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;


/**
 * Class CreateSbMapAttributesTable
 */
class CreateSbMapAttributesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_sb_map_attributes', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('sb_bot_id');
            $table->unsignedInteger('attribute_id')->nullable();
            $table->string('attribute_key');
            $table->string('type', 1); //g: guaranty, c: cfield
            $table->unsignedInteger('cfield_id')->nullable();


            // foreign
            $table->foreign('sb_bot_id')->references('id')->on('api_sb_bots');
            $table->foreign('cfield_id')->references('id')->on('api_cfields');


            // index
            $table->index('attribute_id');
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
        Schema::dropIfExists('api_sb_map_attributes');
    }

}
