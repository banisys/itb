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
        Schema::table('api_python_bots', function (Blueprint $table) {
            $table->smallInteger('deadline_days')->default(30);
            $table->string('robots_url')->nullable();
            $table->string('website_product_pre_path')->nullable();
            $table->string('website_category_pre_path')->nullable();
        });

        Schema::table('api_python_bot_site_links', function (Blueprint $table) {
            $table->string('status',1)->default('p')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_python_bots', function (Blueprint $table) {
            $table->dropColumn('deadline_days');
            $table->dropColumn('robots_url');
            $table->dropColumn('website_product_pre_path');
            $table->dropColumn('website_category_pre_path');
        });

        Schema::table('api_python_bot_site_links', function (Blueprint $table) {
            $table->string('status',1)->default('u')->change();
        });
    }
};
