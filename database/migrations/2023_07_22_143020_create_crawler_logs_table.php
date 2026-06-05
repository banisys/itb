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
        Schema::connection('mysql')->dropIfExists('api_python_crawler_logs');
        Schema::connection('mysql_log')->create('crawler_logs', function (Blueprint $table) {
                $table->id();
                $table->string('store',100);
                $table->string('url')->nullable();
                $table->unsignedBigInteger('site_link_id')->nullable();
                $table->foreign('site_link_id')->references('id')->on('api_python_bot_site_links')->onDelete('cascade');
                $table->string('cause');
                $table->timestamps();


                $table->engine = "MyISAM";
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('mysql')->create('api_python_crawler_logs', function (Blueprint $table) {
            $table->id();
            $table->string('store',100);
            $table->string('url')->nullable();
            $table->unsignedBigInteger('site_link_id')->nullable();
            $table->foreign('site_link_id')->references('id')->on('api_python_bot_site_links')->onDelete('cascade');
            $table->string('cause');
            $table->timestamps();


            $table->engine = "MyISAM";
        });

        Schema::connection('mysql_log')->dropIfExists('crawler_logs');
    }
};
