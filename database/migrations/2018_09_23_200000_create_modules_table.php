<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;


class CreateModulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_modules', function (Blueprint $table) {
            // Structure
            $table->increments('id');
            $table->unsignedInteger('moduleposition_id');
            $table->unsignedInteger('ordering')->default(0);
            $table->string('status', 1)->default('u'); // p, u
            $table->text('roles');

            // Index
            $table->foreign('moduleposition_id')->references('id')->on('api_modulepositions');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_modules');
    }

}
