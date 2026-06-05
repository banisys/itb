<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBadgesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_badges', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('document_id');
            $table->unsignedInteger('user_id');
            $table->string('type', 35);
            $table->timestamp('achieve_date')->nullable();
            $table->date('expire_date')->nullable();
            $table->timestamp('loose_date')->nullable();
            $table->text('comment')->nullable();
            $table->string('status', 1)->default('u'); // p: published | u: unpublished
            $table->timestamps();

            $table->foreign('document_id')->references('id')->on('api_documents');
            $table->foreign('user_id')->references('id')->on('api_users');

            // index
            $table->index('type');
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
        Schema::dropIfExists('api_badges');
    }
}
