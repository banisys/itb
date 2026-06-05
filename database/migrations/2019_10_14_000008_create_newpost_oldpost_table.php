<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNewpostOldpostTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_newpost_oldpost', function (Blueprint $table) {
            $table->unsignedInteger('old_id');
            $table->unsignedBigInteger('new_id');
            $table->string('redirect', 1500);
            $table->primary(['new_id', 'old_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_newpost_oldpost');
    }
}
