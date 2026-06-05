<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBanksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_banks', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('owner')->nullable();
            $table->string('account_no')->nullable();
            $table->string('card_no')->nullable();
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
        Schema::dropIfExists('api_banks');
    }
}
