<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Class CreateRelation2RelationTagTable
 */
class CreateRelation2Relation2TagTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_relation2_relation2_tag', function (Blueprint $table) {
            $table->unsignedInteger('relation2_id');
            $table->unsignedInteger('relation2_tag_id');

            $table->foreign('relation2_id')->references('id')->on('api_store_relations2');
            $table->foreign('relation2_tag_id')->references('id')->on('api_relation2_tags');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_relation2_relation2_tag');
    }

}
