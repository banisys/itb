<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFilesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_files', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('fileable_id');
            $table->string('fileable_type', 20);
            $table->string('path');
            $table->string('title')->nullable();
            $table->string('alt')->nullable();
            $table->string('link', 500)->nullable();
            $table->string('link_target', 20)->nullable();
            $table->unsignedInteger('ordering')->default(0);
            $table->string('rel')->nullable();
            $table->timestamps();


            // Index
            $table->index('fileable_id');
            $table->index('fileable_type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_files');
    }

}
