<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBannersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_banners', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title');
            $table->unsignedInteger('num_days');
            $table->unsignedInteger('price');
            $table->string('position', 50);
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
        Schema::dropIfExists('api_banners');
    }
}
