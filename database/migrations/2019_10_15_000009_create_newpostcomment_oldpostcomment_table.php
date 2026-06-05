<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNewpostcommentOldpostcommentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_newpostcomment_oldpostcomment', function (Blueprint $table) {
            $table->unsignedInteger('old_id');
            $table->unsignedBigInteger('new_id');
            $table->primary(['old_id', 'new_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_newpostcomment_oldpostcomment');
    }
}
