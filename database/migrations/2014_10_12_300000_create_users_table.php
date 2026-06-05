<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('api_users', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('role_id')->default(3);
            $table->unsignedInteger('city_id')->nullable();
            $table->string('name');
            $table->string('email')->unique();
            $table->date('birth_date')->nullable();
            $table->string('gender', 6)->nullable();
            $table->string('mobile', 50)->nullable();
            $table->tinyInteger('active')->default(0);
            $table->string('activation_code', 12)->nullable();
            $table->string('password', 255);
            $table->dateTime('lastlogin_at')->nullable();
            $table->dateTime('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();

            $table->foreign('city_id')->references('id')->on('api_cities');
            $table->foreign('role_id')->references('id')->on('api_roles');


            // Index
            $table->index('name');
            $table->index('gender');
            $table->index('active');
            $table->index('lastlogin_at');
        });

        $this->populate();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('api_users');
    }

    protected function populate()
    {
        // Insert some stuff
        DB::table('api_users')->insert([
            [
                'id' => 1,
                'name' => 'Admin1',
                'email' => 'admin1@local.ltd',
                'role_id' => 1,
                'password' => bcrypt('(EJ30gJKe5*&(RbEz'),
                'active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 2,
                'name' => 'Seller1',
                'email' => 'seller1@local.ltd',
                'role_id' => 2,
                'password' => bcrypt('#R*(jdmah436G'),
                'active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 3,
                'name' => 'User1',
                'email' => 'user1@local.ltd',
                'role_id' => 3,
                'password' => bcrypt('Mnv765^5@dh'),
                'active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 4,
                'name' => 'Operator1',
                'email' => 'operator1@local.ltd',
                'role_id' => 5,
                'password' => bcrypt('Tyudnasg^54J'),
                'active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }

}
