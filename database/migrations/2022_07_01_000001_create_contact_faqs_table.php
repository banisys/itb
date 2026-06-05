<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContactFaqsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_contact_faqs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('questioner_id')->nullable();
            $table->foreign('questioner_id')->references('id')->on('api_users');
            $table->text('question');
            $table->string('email',30)->nullable();
            $table->string('tel',11)->nullable();
            $table->boolean('status')->default('0'); // [0 => unchecked , 1 => checked]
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
        Schema::dropIfExists('api_contact_faqs');
    }
}
