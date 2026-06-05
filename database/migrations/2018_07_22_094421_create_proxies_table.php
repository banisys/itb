<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProxiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_proxies', function (Blueprint $table) {
            $table->increments('id');
            $table->string('type', 20);
            $table->string('ip', 15);
            $table->string('port', 10);
            $table->string('anonymity', 10)->nullable();
            $table->string('country', 2)->nullable();
            $table->string('city', 70)->nullable();
            $table->string('region', 70)->nullable();
            $table->float('latency')->nullable();
            $table->smallInteger('uptime')->nullable();
            $table->boolean('enable')->default(true);
            $table->dateTime('check_date')->nullable();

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
        Schema::dropIfExists('api_proxies');
    }

}
