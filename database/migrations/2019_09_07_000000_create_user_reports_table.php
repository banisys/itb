<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUserReportsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_user_reports', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('price_id');
            $table->unsignedInteger('message_id')->nullable();
            $table->bigInteger('amount');
            $table->tinyInteger('done')->default(0);

            $table->timestamps();

            $table->foreign('price_id')->references('id')->on('api_prices');
            $table->foreign('message_id')->references('id')->on('api_messages');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_user_reports');
    }

}
