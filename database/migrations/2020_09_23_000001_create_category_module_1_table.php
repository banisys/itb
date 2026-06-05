<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCategoryModule1Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_category_module_1', function (Blueprint $table) {
            $table->unsignedInteger('module_id')->index();
            $table->unsignedInteger('category_id')->index();

            $table->foreign('module_id')->references('id')->on('api_modules')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('api_categories')->onDelete('cascade');
            $table->primary(['module_id', 'category_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_category_module_1');
    }
}
