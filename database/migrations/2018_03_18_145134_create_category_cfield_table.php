<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCategoryCfieldTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_category_cfield', function (Blueprint $table) {
            $table->unsignedInteger('category_id')->index();
            $table->unsignedInteger('cfield_id')->index();
            $table->unsignedInteger('ordering')->default(0);

            $table->foreign('category_id')->references('id')->on('api_categories')->onDelete('cascade');
            $table->foreign('cfield_id')->references('id')->on('api_cfields')->onDelete('cascade');
            $table->primary(['category_id', 'cfield_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_category_cfield');
    }
}
