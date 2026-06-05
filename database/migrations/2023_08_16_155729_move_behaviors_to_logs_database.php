<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::connection('mysql')->hasTable('api_behaviors')) {
            return;
        }
        Schema::connection('mysql_log')->create('behaviors', function (Blueprint $table) {
            $table->engine = 'MyISAM';
            $table->bigIncrements('id');
            $table->string('name', 191);
            $table->string('title', 191)->nullable();
            $table->string('page_title', 191)->nullable();
            $table->string('meta_keywords', 191)->nullable();
            $table->string('meta_description', 350)->nullable();
            $table->integer('product_id')->unsigned()->nullable();
            $table->foreign('product_id')->references('id')->on('api_products')->onDelete('set null')->onUpdate('cascade');
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
            $table->timestamp('created_at')->useCurrent();
        });
        $log_db = \Illuminate\Support\Facades\Config::get('database.connections.mysql_log.database');
        $main_db = \Illuminate\Support\Facades\Config::get('database.connections.mysql.database');
        $main_db_prefix = \Illuminate\Support\Facades\Config::get('database.connections.mysql.prefix');

        DB::statement('INSERT' . ' INTO `' . $log_db . '`.`behaviors` (name,title,page_title,meta_keywords,meta_description,product_id,updated_at,created_at ) ' .
            'SELECT' . ' name,title,page_title,meta_keywords,meta_description,product_id,updated_at,created_at FROM `' . $main_db. '`.`' . $main_db_prefix . 'api_behaviors`');
        Schema::connection('mysql')->dropIfExists('api_behaviors');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }
};
