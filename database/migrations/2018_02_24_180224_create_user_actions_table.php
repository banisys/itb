<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUserActionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_user_actions', function (Blueprint $table) {
            $table->increments('id');
	        $table->unsignedInteger('user_id');
	        $table->string('action', 7);
            $table->unsignedInteger('actionable_id');
	        $table->string('actionable_type', 40);
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('api_users')->onDelete('cascade');


            // Index
            $table->index('action');
            $table->index('actionable_type');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_user_actions');
    }
}
