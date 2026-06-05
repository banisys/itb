<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSliderServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_slider_services', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->unsignedInteger('amount');
            $table->unsignedInteger('ordering')->default(1);
            $table->string('contract_type', 5);
            $table->string('explain', 191);
            $table->text('content')->nullable();
            $table->boolean('status')->default(0);
            $table->timestamps();
            $table->index('status');
            $table->index('amount');
            $table->index('contract_type');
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
        Schema::dropIfExists('api_slider_services');
    }
}
