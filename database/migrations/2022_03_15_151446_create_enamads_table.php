<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

class CreateEnamadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('api_enamads', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('domain');
            $table->string('enamad');
            $table->string('owner');
            $table->string('approvedate', 10);
            $table->date('approvedate_gregorian');
            $table->string('expdate', 10);
            $table->date('expdate_gregorian');
            $table->string('address', 1000);
            $table->string('telephone');
            $table->jsonb('geo_point');
            $table->string('email');
            $table->string('answer_time');
            $table->jsonb('extra');
            $table->jsonb('more_extra');
            $table->jsonb('api_data');
            $table->string('status', 1); // (i: invalid  -  d: doesnt have) | (v: valid  -  h: has) | e: expired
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
        DB::statement("SET foreign_key_checks=0");
        Schema::dropIfExists('api_enamads');
        DB::statement("SET foreign_key_checks=1");
    }
}
