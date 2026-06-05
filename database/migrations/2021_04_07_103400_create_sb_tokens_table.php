<?php


use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;


/**
 * Class CreateSbTokensTable
 */
class CreateSbTokensTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_sb_tokens', function (Blueprint $table) {
            $table->increments('id');
            $table->string('token', 32);
            $table->dateTime('expired_at');


            // index
            $table->index('token');
            $table->index('expired_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_sb_tokens');
    }

}
