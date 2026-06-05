<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateModulePageTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_module_page', function (Blueprint $table) {
            $table->unsignedInteger('module_id')->index();
            $table->unsignedInteger('page_id')->index();

            $table->foreign('module_id')->references('id')->on('api_modules')->onDelete('cascade');
            $table->foreign('page_id')->references('id')->on('api_pages')->onDelete('cascade');
            $table->primary(['module_id', 'page_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_module_page');
    }
}
