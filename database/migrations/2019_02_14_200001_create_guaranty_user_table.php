<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGuarantyUserTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_guaranty_user', function (Blueprint $table) {
            $table->unsignedInteger('guaranty_id')->index();
            $table->unsignedInteger('user_id')->index();
            $table->float('score', 8)->default(0);

            $table->foreign('guaranty_id')->references('id')->on('api_guaranties')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('api_users')->onDelete('cascade');
            $table->primary(['guaranty_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_guaranty_user');
    }

}
