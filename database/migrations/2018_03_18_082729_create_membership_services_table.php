<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMembershipServicesTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_membership_services', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->string('page_title')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('meta_description', 350)->nullable();
            $table->unsignedInteger('clicks')->default(0);
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->unsignedSmallInteger('active')->default(0);
            $table->unsignedInteger('prices_count')->default(0);
            $table->boolean('status')->default(false);  //1, 0
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('api_users');

            // Index
            $table->index('clicks');
            $table->index('start_at');
            $table->index('end_at');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('api_membership_services');
    }

}
