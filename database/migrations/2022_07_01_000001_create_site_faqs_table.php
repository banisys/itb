<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSiteFaqsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_site_faqs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('creator_id')->nullable();
            $table->foreign('creator_id')->references('id')->on('api_users');
            $table->unsignedInteger('subject_id');
            $table->foreign('subject_id')->references('id')->on('api_contact_subjects');
            $table->text('question');
            $table->text('answer');
            $table->string('status',1)->default('u'); // [u => unchecked , s => suspend , p => publish]
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_site_faqs');
    }
}
