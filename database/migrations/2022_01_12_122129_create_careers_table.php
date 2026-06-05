<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class CreateCareersTable
 */
class CreateCareersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_careers', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->string('name');
            $table->string('email');
            $table->string('mobile');
            $table->boolean('married');
            $table->string('address');
            $table->date('date_of_birth')->nullable();
            $table->string('education');
            $table->string('certificate');
            $table->string('position');
            $table->string('description', 1000)->nullable();
            $table->string('resume');
            $table->ipAddress('ip');
            $table->string('status')->default('p');
            $table->boolean('archive')->default(0);
            $table->string('comment', 150)->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('api_users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_careers');
    }
}
