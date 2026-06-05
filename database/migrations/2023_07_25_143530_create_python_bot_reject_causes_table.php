<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('api_python_bot_reject_causes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title',100);
            $table->string('status',1)->default('p');
            $table->string('type',2); // pr: permanent rejected, tr: temporary rejected
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_python_bot_reject_causes');
    }
};
