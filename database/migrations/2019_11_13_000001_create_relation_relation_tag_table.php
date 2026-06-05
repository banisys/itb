<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 *
 * Class CreateSalesExpertStoreTable
 * Intermediate tables for keep sales experts stores
 *
 */
class CreateRelationRelationTagTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_relation_relation_tag', function (Blueprint $table) {
            $table->unsignedInteger('relation_id');
            $table->unsignedInteger('relation_tag_id');

            $table->foreign('relation_id')->references('id')->on('api_store_relations');
            $table->foreign('relation_tag_id')->references('id')->on('api_relation_tags');
            $table->index(['relation_id', 'relation_tag_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_relation_relation_tag');
    }

}
