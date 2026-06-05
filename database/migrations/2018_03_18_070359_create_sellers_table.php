<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class CreateSellersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_sellers', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');

            $table->string('store_name');
            $table->string('alias', 20)->unique();
            $table->unsignedInteger('prices_count');
            $table->unsignedInteger('store_file_id')->nullable();

            $table->string('manager_name')->nullable();
            $table->string('manager_email')->nullable();
            $table->unsignedInteger('manager_file_id')->nullable();
            $table->string('manager_gender', 6)->nullable();

            $table->string('website')->nullable();
            $table->string('tel')->nullable();
            $table->string('fax')->nullable();
            $table->string('address', 300)->nullable();
            $table->string('activity_description', 5000)->nullable();

            $table->string('telegram')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('instagram')->nullable();
            $table->string('status', 1)->default('p'); // a:approved, r:rejected, p:pending
            $table->string('page_title')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('meta_description')->nullable();

            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('api_users');

            // Index
            $table->index('store_name');
            $table->index('alias');
            $table->index('manager_name');
            $table->index('status');
            $table->index('created_at');
        });

        $this->populate();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_sellers');
    }

    /**
     * @return void
     */
    protected function populate(): void
    {
        // Insert some stuff
        DB::table('api_sellers')->insert([
            'store_name' => 'آی تی بازار',
            'alias' => '1000000',
            'user_id' => 2,
            'status' => 'p',
            'prices_count' => 300,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }

}
