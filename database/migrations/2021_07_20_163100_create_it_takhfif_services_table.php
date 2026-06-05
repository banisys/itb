<?php


use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;


/**
 * Class CreateItTakhfifServicesTable
 */
class CreateItTakhfifServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_it_takhfif_services', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->string('type', 5);
            $table->unsignedInteger('amount');
            $table->tinyInteger('active')->default(0);
            $table->timestamps();

            // foreign
            $table->foreign('user_id')->references('id')->on('api_users');

            // index
            $table->index('user_id');
            $table->index('active');
            $table->index('type');
            $table->index('start_at');
            $table->index('end_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_it_takhfif_services');
    }

}
