<?php


use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;


/**
 * Class CreateItTakhfifBannersTable
 */
class CreateItTakhfifBannersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_it_takhfif_banners', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('it_takhfif_service_id');
            $table->string('title');
            $table->string('link_owner', 500);
            $table->string('link_image', 500);
            $table->string('link_title', 500);
            $table->unsignedInteger('price');
            $table->unsignedInteger('price_with_discount');
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->tinyInteger('active')->default(0);
            $table->tinyInteger('in_stock')->default(1);
            $table->timestamps();

            // foreign
            $table->foreign('it_takhfif_service_id')->references('id')->on('api_it_takhfif_services');

            // index
            $table->index('it_takhfif_service_id');
            $table->index('active');
            $table->index('start_at');
            $table->index('end_at');
            $table->index('in_stock');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_it_takhfif_banners');
    }

}
