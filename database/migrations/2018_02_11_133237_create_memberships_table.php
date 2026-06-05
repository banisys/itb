<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMembershipsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_memberships', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title');
            $table->unsignedInteger('days_count');
            $table->unsignedInteger('prices_count');
            $table->unsignedInteger('price');
            $table->string('status', 1)->default('u'); // p, u, a, t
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
        Schema::dropIfExists('api_memberships');
    }
}
