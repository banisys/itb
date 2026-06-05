<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGuarantiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_guaranties', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('company_name')->nullable();
            $table->string('website')->nullable();
            $table->string('tel', 50)->nullable();
            $table->string('fax', 50)->nullable();
            $table->string('address')->nullable();
            $table->string('email')->nullable();
            $table->tinyInteger('score')->default(1);
            $table->float('users_score')->default(1);
            $table->unsignedInteger('users_count')->default(1);
            $table->text('description')->nullable();
            $table->string('page_title')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->string('status', 1)->default('u'); // p, u, a, t
            $table->timestamps();


            // Index
            $table->index('name');
            $table->index('company_name');
            $table->index('website');
            $table->index('email');
            $table->index('score');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_guaranties');
    }
}
