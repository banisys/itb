<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCommentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_comments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('parent_id')->nullable();
            $table->unsignedInteger('commentable_id');
            $table->string('commentable_type');
            $table->unsignedTinyInteger('score')->nullable();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('ip', 15)->nullable();
            $table->string('text', 3000);
            $table->string('status', 1)->default('u'); // p, u, a, t
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('api_users');
            $table->foreign('parent_id')->references('id')->on('api_comments');


            // index
            $table->index('commentable_type');
            $table->index('name');
            $table->index('email');
            $table->index('website');
            $table->index('ip');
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
        Schema::dropIfExists('api_comments');
    }
}
