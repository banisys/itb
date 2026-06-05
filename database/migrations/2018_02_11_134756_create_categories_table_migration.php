<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class CreateCategoriesTableMigration extends Migration
{
    public function up()
    {
        Schema::create('api_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('alias')->nullable();
            $table->string('page_title')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('meta_description', 350)->nullable();
            $table->text('description')->nullable();
            $table->string('status', 1)->default('u'); // p, u, a, t
            $table->unsignedInteger('image_id')->nullable();
            $table->unsignedInteger('image_big_id')->nullable();
            $table->unsignedInteger('image_menu_id')->nullable();
            $table->unsignedInteger('ordering')->default(0);
            $table->text('modules')->nullable();
            $table->text('bannerservices')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('image_id')->references('id')->on('api_files');
            $table->foreign('image_big_id')->references('id')->on('api_files');
            $table->foreign('image_menu_id')->references('id')->on('api_files');

            $table->nestedSet();


            // Index
            $table->index('name');
            $table->index('alias');
            $table->index('status');
            $table->index('ordering');
        });
    }

    public function down()
    {
        Schema::dropIfExists('api_categories');
    }
}
