<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSpecialSuggestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_special_suggestions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('widget_id');
            $table->string('button1');
            $table->string('button2');
            $table->string('button1_link', 500);
            $table->string('button2_link', 500);
            $table->unsignedInteger('ordering')->default(0);
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->bigInteger('price');
            $table->bigInteger('price_with_discount');
            $table->string('description', 3000)->nullable();
            $table->string('status', 1)->default('u'); // p, u
            $table->timestamps();

            $table->foreign('widget_id')->references('id')->on('api_widgets')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_special_suggestions');
    }
}
