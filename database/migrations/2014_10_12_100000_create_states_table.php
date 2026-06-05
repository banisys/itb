<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Carbon\Carbon;

class CreateStatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_states', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('alias');
            $table->string('code', 3)->nullable();
            $table->unsignedInteger('ordering')->default(1);
            $table->string('status', 1)->default('u'); // p, u, a, t
            $table->timestamps();

            $table->index('alias');
            $table->index('code');
            $table->index('status');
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
        Schema::dropIfExists('api_states');
    }

    private function populate()
    {
        $now = Carbon::now();
        DB::table('api_states')->insert([[
            'id' => 1,
            'name' => 'تهران',
            'alias' => 'tehran',
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '021'
        ], [
            'id' => 2,
            'name' => 'مرکزی',
            'alias' => 'markazi',
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '086'
        ], [
            'id' => 3,
            'name' => 'گیلان',
            'alias' => 'gilan',
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '013'
        ], [
            'id' => 5,
            'name' => 'اصفهان',
            'alias' => 'isfahan',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '031'
        ], [
            'id' => 6,
            'name' => 'مازندران',
            'alias' => 'mazandaran',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '011'
        ], [
            'id' => 7,
            'name' => 'سیستان و بلوچستان',
            'alias' => 'sistan-and-baluchestan',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '054'
        ], [
            'id' => 8,
            'name' => 'خراسان رضوی',
            'alias' => 'razavi-khorasan',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '051'
        ], [
            'id' => 9,
            'name' => 'کرمان',
            'alias' => 'kerman',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '034'
        ], [
            'id' => 10,
            'name' => 'آذربایجان شرقی',
            'alias' => 'east-azerbaijan',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '041'
        ], [
            'id' => 11,
            'name' => 'آذربایجان غربی',
            'alias' => 'west-azerbaijan',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '044'
        ], [
            'id' => 12,
            'name' => 'اردبیل',
            'alias' => 'ardabil',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '045'
        ], [
            'id' => 13,
            'name' => 'البرز',
            'alias' => 'alborz',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '026'
        ], [
            'id' => 14,
            'name' => 'ایلام',
            'alias' => 'ilam',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '084'
        ], [
            'id' => 15,
            'name' => 'بوشهر',
            'alias' => 'bushehr',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '077'
        ], [
            'id' => 16,
            'name' => 'چهارمحال بختیاری',
            'alias' => 'chaharmahal-and-bakhtiari',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '038'
        ], [
            'id' => 17,
            'name' => 'خراسان جنوبی',
            'alias' => 'south-khorasan',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '056'
        ], [
            'id' => 18,
            'name' => 'خراسان شمالی',
            'alias' => 'north-khorasan',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '058'
        ], [
            'id' => 19,
            'name' => 'خوزستان',
            'alias' => 'khuzestan',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '061'
        ], [
            'id' => 20,
            'name' => 'زنجان',
            'alias' => 'zanjan',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '024'
        ], [
            'id' => 21,
            'name' => 'سمنان',
            'alias' => 'semnan',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '023'
        ], [
            'id' => 22,
            'name' => 'فارس',
            'alias' => 'fars',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '071'
        ], [
            'id' => 23,
            'name' => 'قزوین',
            'alias' => 'qazvin',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '028'
        ], [
            'id' => 24,
            'name' => 'قــم',
            'alias' => 'qom',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '025'
        ], [
            'id' => 25,
            'name' => 'کردستان',
            'alias' => 'kurdistan',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '087'
        ], [
            'id' => 26,
            'name' => 'کرمانشاه',
            'alias' => 'kermanshah',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '083'
        ], [
            'id' => 27,
            'name' => 'کهگیلویه و بویراحمد',
            'alias' => 'kohgiluyeh-and-boyer-ahmad',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '074'
        ], [
            'id' => 28,
            'name' => 'گلستان',
            'alias' => 'golestan',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '017'
        ], [
            'id' => 29,
            'name' => 'لرستان',
            'alias' => 'lorestan',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '066'
        ], [
            'id' => 30,
            'name' => 'هرمزگان',
            'alias' => 'hormozgan',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '076'
        ], [
            'id' => 31,
            'name' => 'همدان',
            'alias' => 'hamadan',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '081'
        ], [
            'id' => 32,
            'name' => 'یــزد',
            'alias' => 'yazd',
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
            'code' => '035'
        ]]);
    }

}
