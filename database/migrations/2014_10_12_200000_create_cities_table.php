<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CreateCitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_cities', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('alias');
            $table->unsignedInteger('state_id');
            $table->unsignedInteger('ordering')->default(1);
            $table->string('status', 1)->default('u'); // p, u, a, t
            $table->timestamps();

            $table->foreign('state_id')->references('id')->on('api_states');


            // index
            $table->index('name');
            $table->index('alias');
            $table->index('ordering');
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
        Schema::dropIfExists('api_cities');
    }

    /**
     * @return void
     */
    private function populate(): void
    {
        $now = Carbon::now();
        DB::table('api_cities')->insert([[
            'id' => 17,
            'name' => 'آبدانان',
            'alias' => 'بازار-کامپیوتر-آبدانان',
            'state_id' => 14,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
        ], [
            'id' => 18,
            'name' => 'ایلام',
            'alias' => 'بازار-کامپیوتر-ایلام',
            'state_id' => 14,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now,
        ], [
            'id' => 19,
            'name' => 'ایوان',
            'alias' => 'بازار-کامپیوتر-ایوان',
            'state_id' => 14,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 20,
            'name' => 'دره شهر',
            'alias' => 'بازار-کامپیوتر-دره-شهر',
            'state_id' => 14,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 21,
            'name' => 'دهلران',
            'alias' => 'بازار-کامپیوتر-دهلران',
            'state_id' => 14,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 26,
            'name' => 'شیروان',
            'alias' => 'بازار-کامپیوتر-شیروان',
            'state_id' => 14,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 27,
            'name' => 'مهران',
            'alias' => 'بازار-کامپیوتر-مهران',
            'state_id' => 14,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 28,
            'name' => 'اسلامشهر',
            'alias' => 'بازار-کامپیوتر-اسلامشهر',
            'state_id' => 1,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 29,
            'name' => 'پاکدشت',
            'alias' => 'بازار-کامپیوتر-پاکدشت',
            'state_id' => 1,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 31,
            'name' => 'شمیرانات',
            'alias' => 'بازار-کامپیوتر-شمیرانات',
            'state_id' => 1,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 32,
            'name' => 'دماوند',
            'alias' => 'بازار-کامپیوتر-دماوند',
            'state_id' => 1,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 34,
            'name' => 'رباط کریم',
            'alias' => 'بازار-کامپیوتر-رباط-کریم',
            'state_id' => 1,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 35,
            'name' => 'شهر ری',
            'alias' => 'بازار-کامپیوتر-شهر-ری',
            'state_id' => 1,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 36,
            'name' => 'شهر قدس',
            'alias' => 'بازار-کامپیوتر-شهر-قدس',
            'state_id' => 1,
            'ordering' => 9,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 37,
            'name' => 'شهریار',
            'alias' => 'بازار-کامپیوتر-شهریار',
            'state_id' => 1,
            'ordering' => 10,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 38,
            'name' => 'فیروزکوه',
            'alias' => 'بازار-کامپیوتر-فیروزکوه',
            'state_id' => 1,
            'ordering' => 11,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 39,
            'name' => 'ورامین',
            'alias' => 'بازار-کامپیوتر-ورامین',
            'state_id' => 1,
            'ordering' => 12,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 40,
            'name' => 'آبادان',
            'alias' => 'بازار-کامپیوتر-آبادان',
            'state_id' => 19,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 41,
            'name' => 'امیدیه',
            'alias' => 'بازار-کامپیوتر-امیدیه',
            'state_id' => 19,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 42,
            'name' => 'اندیمشک',
            'alias' => 'بازار-کامپیوتر-اندیمشک',
            'state_id' => 19,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 43,
            'name' => 'اهواز',
            'alias' => 'بازار-کامپیوتر-اهواز',
            'state_id' => 19,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 44,
            'name' => 'ایذه',
            'alias' => 'بازار-کامپیوتر-ایذه',
            'state_id' => 19,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 45,
            'name' => 'باغ ملک',
            'alias' => 'بازار-کامپیوتر-باغ-ملک',
            'state_id' => 19,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 47,
            'name' => 'بندرماهشهر',
            'alias' => 'بازار-کامپیوتر-بندرماهشهر',
            'state_id' => 19,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 49,
            'name' => 'بهبهان',
            'alias' => 'بازار-کامپیوتر-بهبهان',
            'state_id' => 19,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 50,
            'name' => 'خرمشهر',
            'alias' => 'بازار-کامپیوتر-خرمشهر',
            'state_id' => 19,
            'ordering' => 9,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 51,
            'name' => 'دزفول',
            'alias' => 'بازار-کامپیوتر-دزفول',
            'state_id' => 19,
            'ordering' => 10,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 54,
            'name' => 'رامهرمز',
            'alias' => 'بازار-کامپیوتر-رامهرمز',
            'state_id' => 19,
            'ordering' => 11,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 55,
            'name' => 'شادگان',
            'alias' => 'بازار-کامپیوتر-شادگان',
            'state_id' => 19,
            'ordering' => 12,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 56,
            'name' => 'شوش',
            'alias' => 'بازار-کامپیوتر-شوش',
            'state_id' => 19,
            'ordering' => 13,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 57,
            'name' => 'شوشتر',
            'alias' => 'بازار-کامپیوتر-شوشتر',
            'state_id' => 19,
            'ordering' => 14,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 58,
            'name' => 'لالی',
            'alias' => 'بازار-کامپیوتر-لالی',
            'state_id' => 19,
            'ordering' => 15,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 60,
            'name' => 'مسجدسلیمان',
            'alias' => 'بازار-کامپیوتر-مسجدسلیمان',
            'state_id' => 19,
            'ordering' => 16,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 61,
            'name' => 'هندیجان',
            'alias' => 'بازار-کامپیوتر-هندیجان',
            'state_id' => 19,
            'ordering' => 17,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 62,
            'name' => 'آباده',
            'alias' => 'بازار-کامپیوتر-آباده',
            'state_id' => 22,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 63,
            'name' => 'ارسنجان',
            'alias' => 'بازار-کامپیوتر-ارسنجان',
            'state_id' => 22,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 64,
            'name' => 'استهبان',
            'alias' => 'بازار-کامپیوتر-استهبان',
            'state_id' => 22,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 65,
            'name' => 'اقلید',
            'alias' => 'بازار-کامپیوتر-اقلید',
            'state_id' => 22,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 66,
            'name' => 'بوانات',
            'alias' => 'بازار-کامپیوتر-بوانات',
            'state_id' => 22,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 67,
            'name' => 'جهرم',
            'alias' => 'بازار-کامپیوتر-جهرم',
            'state_id' => 22,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 68,
            'name' => 'خرم بید',
            'alias' => 'بازار-کامپیوتر-خرم-بید',
            'state_id' => 22,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 69,
            'name' => 'داراب',
            'alias' => 'بازار-کامپیوتر-داراب',
            'state_id' => 22,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 70,
            'name' => 'زرین شهر',
            'alias' => 'بازار-کامپیوتر-زرین-شهر',
            'state_id' => 22,
            'ordering' => 9,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 71,
            'name' => 'سپیدان',
            'alias' => 'بازار-کامپیوتر-سپیدان',
            'state_id' => 22,
            'ordering' => 10,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 72,
            'name' => 'شیراز',
            'alias' => 'بازار-کامپیوتر-شیراز',
            'state_id' => 22,
            'ordering' => 11,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 73,
            'name' => 'فراشبند',
            'alias' => 'بازار-کامپیوتر-فراشبند',
            'state_id' => 22,
            'ordering' => 12,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 74,
            'name' => 'فسا',
            'alias' => 'بازار-کامپیوتر-فسا',
            'state_id' => 22,
            'ordering' => 13,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 75,
            'name' => 'فیروز آباد',
            'alias' => 'بازار-کامپیوتر-فیروز-آباد',
            'state_id' => 22,
            'ordering' => 14,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 77,
            'name' => 'قیروکارزین',
            'alias' => 'بازار-کامپیوتر-قیروکارزین',
            'state_id' => 22,
            'ordering' => 15,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 78,
            'name' => 'کازرون',
            'alias' => 'بازار-کامپیوتر-کازرون',
            'state_id' => 22,
            'ordering' => 16,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 79,
            'name' => 'لارستان',
            'alias' => 'بازار-کامپیوتر-لارستان',
            'state_id' => 22,
            'ordering' => 17,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 80,
            'name' => 'لامرد',
            'alias' => 'بازار-کامپیوتر-لامرد',
            'state_id' => 22,
            'ordering' => 18,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 81,
            'name' => 'مرودشت',
            'alias' => 'بازار-کامپیوتر-مرودشت',
            'state_id' => 22,
            'ordering' => 19,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 82,
            'name' => 'ممسنی',
            'alias' => 'بازار-کامپیوتر-ممسنی',
            'state_id' => 22,
            'ordering' => 20,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 83,
            'name' => 'مهر',
            'alias' => 'بازار-کامپیوتر-مهر',
            'state_id' => 22,
            'ordering' => 21,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 84,
            'name' => 'نیریز',
            'alias' => 'بازار-کامپیوتر-نیریز',
            'state_id' => 22,
            'ordering' => 22,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 85,
            'name' => 'بویر احمد',
            'alias' => 'بازار-کامپیوتر-بویر-احمد',
            'state_id' => 27,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 86,
            'name' => 'دنا',
            'alias' => 'بازار-کامپیوتر-دنا',
            'state_id' => 27,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 87,
            'name' => 'گچساران',
            'alias' => 'بازار-کامپیوتر-گچساران',
            'state_id' => 27,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 88,
            'name' => 'یاسوج',
            'alias' => 'بازار-کامپیوتر-یاسوج',
            'state_id' => 27,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 89,
            'name' => 'ازنا',
            'alias' => 'بازار-کامپیوتر-ازنا',
            'state_id' => 29,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 90,
            'name' => 'الیگودرز',
            'alias' => 'بازار-کامپیوتر-الیگودرز',
            'state_id' => 29,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 91,
            'name' => 'بروجرد',
            'alias' => 'بازار-کامپیوتر-بروجرد',
            'state_id' => 29,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 92,
            'name' => 'پلدختر',
            'alias' => 'بازار-کامپیوتر-پلدختر',
            'state_id' => 29,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 93,
            'name' => 'خرم آباد',
            'alias' => 'بازار-کامپیوتر-خرم-آباد',
            'state_id' => 29,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 94,
            'name' => 'دلفان',
            'alias' => 'بازار-کامپیوتر-دلفان',
            'state_id' => 29,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 95,
            'name' => 'دورود',
            'alias' => 'بازار-کامپیوتر-دورود',
            'state_id' => 29,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 96,
            'name' => 'سلسله',
            'alias' => 'بازار-کامپیوتر-سلسله',
            'state_id' => 29,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 97,
            'name' => 'کوهدشت',
            'alias' => 'بازار-کامپیوتر-کوهدشت',
            'state_id' => 29,
            'ordering' => 9,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 99,
            'name' => 'دامغان',
            'alias' => 'بازار-کامپیوتر-دامغان',
            'state_id' => 21,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 100,
            'name' => 'سمنان',
            'alias' => 'بازار-کامپیوتر-سمنان',
            'state_id' => 21,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 101,
            'name' => 'شاهرود',
            'alias' => 'بازار-کامپیوتر-شاهرود',
            'state_id' => 21,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 102,
            'name' => 'گرمسار',
            'alias' => 'بازار-کامپیوتر-گرمسار',
            'state_id' => 21,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 103,
            'name' => 'قم',
            'alias' => 'بازار-کامپیوتر-قم',
            'state_id' => 24,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 105,
            'name' => 'پاوه',
            'alias' => 'بازار-کامپیوتر-پاوه',
            'state_id' => 26,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 107,
            'name' => 'جوانرود',
            'alias' => 'بازار-کامپیوتر-جوانرود',
            'state_id' => 26,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 108,
            'name' => 'سرپل ذهاب',
            'alias' => 'بازار-کامپیوتر-سرپل-ذهاب',
            'state_id' => 26,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 109,
            'name' => 'سنقر',
            'alias' => 'بازار-کامپیوتر-سنقر',
            'state_id' => 26,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 110,
            'name' => 'صحنه',
            'alias' => 'بازار-کامپیوتر-صحنه',
            'state_id' => 26,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 111,
            'name' => 'قصر شیرین',
            'alias' => 'بازار-کامپیوتر-قصر-شیرین',
            'state_id' => 26,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 112,
            'name' => 'کرمانشاه',
            'alias' => 'بازار-کامپیوتر-کرمانشاه',
            'state_id' => 26,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 113,
            'name' => 'کنگاور',
            'alias' => 'بازار-کامپیوتر-کنگاور',
            'state_id' => 26,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 114,
            'name' => 'گیلان غرب',
            'alias' => 'بازار-کامپیوتر-گیلان-غرب',
            'state_id' => 26,
            'ordering' => 9,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 115,
            'name' => 'هرسین',
            'alias' => 'بازار-کامپیوتر-هرسین',
            'state_id' => 26,
            'ordering' => 10,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 116,
            'name' => 'اسد آباد',
            'alias' => 'بازار-کامپیوتر-اسد-آباد',
            'state_id' => 31,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 117,
            'name' => 'بهار',
            'alias' => 'بازار-کامپیوتر-بهار',
            'state_id' => 31,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 118,
            'name' => 'تویسرکان',
            'alias' => 'بازار-کامپیوتر-تویسرکان',
            'state_id' => 31,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 119,
            'name' => 'رزن',
            'alias' => 'بازار-کامپیوتر-رزن',
            'state_id' => 31,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 120,
            'name' => 'کبودر آهنگ',
            'alias' => 'بازار-کامپیوتر-کبودر-آهنگ',
            'state_id' => 31,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 121,
            'name' => 'ملایر',
            'alias' => 'بازار-کامپیوتر-ملایر',
            'state_id' => 31,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 122,
            'name' => 'نهاوند',
            'alias' => 'بازار-کامپیوتر-نهاوند',
            'state_id' => 31,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 123,
            'name' => 'همدان',
            'alias' => 'بازار-کامپیوتر-همدان',
            'state_id' => 31,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 124,
            'name' => 'بندر دیر',
            'alias' => 'بازار-کامپیوتر-بندر-دیر',
            'state_id' => 15,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 125,
            'name' => 'بندر دیلم',
            'alias' => 'بازار-کامپیوتر-بندر-دیلم',
            'state_id' => 15,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 126,
            'name' => 'بندر کنگان',
            'alias' => 'بازار-کامپیوتر-بندر-کنگان',
            'state_id' => 15,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 127,
            'name' => 'بندر گناوه',
            'alias' => 'بازار-کامپیوتر-بندر-گناوه',
            'state_id' => 15,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 128,
            'name' => 'بوشهر',
            'alias' => 'بازار-کامپیوتر-بوشهر',
            'state_id' => 15,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 129,
            'name' => 'تنگستان',
            'alias' => 'بازار-کامپیوتر-تنگستان',
            'state_id' => 15,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 130,
            'name' => 'دشتستان',
            'alias' => 'بازار-کامپیوتر-دشتستان',
            'state_id' => 15,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 131,
            'name' => 'دشتی',
            'alias' => 'بازار-کامپیوتر-دشتی',
            'state_id' => 15,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 132,
            'name' => 'بیرجند',
            'alias' => 'بازار-کامپیوتر-بیرجند',
            'state_id' => 17,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 133,
            'name' => 'سربیشه',
            'alias' => 'بازار-کامپیوتر-سربیشه',
            'state_id' => 17,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 134,
            'name' => 'نهبندان',
            'alias' => 'بازار-کامپیوتر-نهبندان',
            'state_id' => 17,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 135,
            'name' => 'بردسکن',
            'alias' => 'بازار-کامپیوتر-بردسکن',
            'state_id' => 8,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 136,
            'name' => 'تایباد',
            'alias' => 'بازار-کامپیوتر-تایباد',
            'state_id' => 8,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 137,
            'name' => 'تربت جام',
            'alias' => 'بازار-کامپیوتر-تربت-جام',
            'state_id' => 8,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 140,
            'name' => 'چناران',
            'alias' => 'بازار-کامپیوتر-چناران',
            'state_id' => 8,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 141,
            'name' => 'خلیل آباد',
            'alias' => 'بازار-کامپیوتر-خلیل-آباد',
            'state_id' => 8,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 142,
            'name' => 'خواف',
            'alias' => 'بازار-کامپیوتر-خواف',
            'state_id' => 8,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 143,
            'name' => 'درگز',
            'alias' => 'بازار-کامپیوتر-درگز',
            'state_id' => 8,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 144,
            'name' => 'رشتخوار',
            'alias' => 'بازار-کامپیوتر-رشتخوار',
            'state_id' => 8,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 145,
            'name' => 'سبزوار',
            'alias' => 'بازار-کامپیوتر-سبزوار',
            'state_id' => 8,
            'ordering' => 9,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 146,
            'name' => 'سرخس',
            'alias' => 'بازار-کامپیوتر-سرخس',
            'state_id' => 8,
            'ordering' => 10,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 147,
            'name' => 'فردوس',
            'alias' => 'بازار-کامپیوتر-فردوس',
            'state_id' => 8,
            'ordering' => 11,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 148,
            'name' => 'فریمان',
            'alias' => 'بازار-کامپیوتر-فریمان',
            'state_id' => 8,
            'ordering' => 12,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 149,
            'name' => 'قائنات',
            'alias' => 'بازار-کامپیوتر-قائنات',
            'state_id' => 8,
            'ordering' => 13,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 150,
            'name' => 'قوچان',
            'alias' => 'بازار-کامپیوتر-قوچان',
            'state_id' => 8,
            'ordering' => 14,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 151,
            'name' => 'کاشمر',
            'alias' => 'بازار-کامپیوتر-کاشمر',
            'state_id' => 8,
            'ordering' => 15,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 152,
            'name' => 'کلات',
            'alias' => 'بازار-کامپیوتر-کلات',
            'state_id' => 8,
            'ordering' => 16,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 153,
            'name' => 'گناباد',
            'alias' => 'بازار-کامپیوتر-گناباد',
            'state_id' => 8,
            'ordering' => 17,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 156,
            'name' => 'مشهد',
            'alias' => 'بازار-کامپیوتر-مشهد',
            'state_id' => 8,
            'ordering' => 18,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 157,
            'name' => 'نیشابور',
            'alias' => 'بازار-کامپیوتر-نیشابور',
            'state_id' => 8,
            'ordering' => 19,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 158,
            'name' => 'اسفراین',
            'alias' => 'بازار-کامپیوتر-اسفراین',
            'state_id' => 18,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 159,
            'name' => 'بجنورد',
            'alias' => 'بازار-کامپیوتر-بجنورد',
            'state_id' => 18,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 160,
            'name' => 'جاجرم',
            'alias' => 'بازار-کامپیوتر-جاجرم',
            'state_id' => 18,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 161,
            'name' => 'شیروان',
            'alias' => 'بازار-کامپیوتر-شیروان',
            'state_id' => 18,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 163,
            'name' => 'ایرانشهر',
            'alias' => 'بازار-کامپیوتر-ایرانشهر',
            'state_id' => 7,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 164,
            'name' => 'چابهار',
            'alias' => 'بازار-کامپیوتر-چابهار',
            'state_id' => 7,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 165,
            'name' => 'خاش',
            'alias' => 'بازار-کامپیوتر-خاش',
            'state_id' => 7,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 166,
            'name' => 'زابل',
            'alias' => 'بازار-کامپیوتر-زابل',
            'state_id' => 7,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 167,
            'name' => 'زاهدان',
            'alias' => 'بازار-کامپیوتر-زاهدان',
            'state_id' => 7,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 168,
            'name' => 'سراوان',
            'alias' => 'بازار-کامپیوتر-سراوان',
            'state_id' => 7,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 169,
            'name' => 'سرباز',
            'alias' => 'بازار-کامپیوتر-سرباز',
            'state_id' => 7,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 170,
            'name' => 'نیک شهر',
            'alias' => 'بازار-کامپیوتر-نیک-شهر',
            'state_id' => 7,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 171,
            'name' => 'ابوموسی',
            'alias' => 'بازار-کامپیوتر-ابوموسی',
            'state_id' => 30,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 172,
            'name' => 'بستک',
            'alias' => 'بازار-کامپیوتر-بستک',
            'state_id' => 30,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 173,
            'name' => 'بندر جاسک',
            'alias' => 'بازار-کامپیوتر-بندر-جاسک',
            'state_id' => 30,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 174,
            'name' => 'بندر عباس',
            'alias' => 'بازار-کامپیوتر-بندر-عباس',
            'state_id' => 30,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 175,
            'name' => 'بندر لنگه',
            'alias' => 'بازار-کامپیوتر-بندر-لنگه',
            'state_id' => 30,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 176,
            'name' => 'حاجی آباد',
            'alias' => 'بازار-کامپیوتر-حاجی-آباد',
            'state_id' => 30,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 178,
            'name' => 'رودان',
            'alias' => 'بازار-کامپیوتر-رودان',
            'state_id' => 30,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 179,
            'name' => 'قشم',
            'alias' => 'بازار-کامپیوتر-قشم',
            'state_id' => 30,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 180,
            'name' => 'میناب',
            'alias' => 'بازار-کامپیوتر-میناب',
            'state_id' => 30,
            'ordering' => 9,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 181,
            'name' => 'آذر شهر',
            'alias' => 'بازار-کامپیوتر-آذر-شهر',
            'state_id' => 10,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 182,
            'name' => 'اسکو',
            'alias' => 'بازار-کامپیوتر-اسکو',
            'state_id' => 10,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 183,
            'name' => 'اهر',
            'alias' => 'بازار-کامپیوتر-اهر',
            'state_id' => 10,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 184,
            'name' => 'بستان آباد',
            'alias' => 'بازار-کامپیوتر-بستان-آباد',
            'state_id' => 10,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 185,
            'name' => 'بناب',
            'alias' => 'بازار-کامپیوتر-بناب',
            'state_id' => 10,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 186,
            'name' => 'تبریز',
            'alias' => 'بازار-کامپیوتر-تبریز',
            'state_id' => 10,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 187,
            'name' => 'جلفا',
            'alias' => 'بازار-کامپیوتر-جلفا',
            'state_id' => 10,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 188,
            'name' => 'چاراویماق',
            'alias' => 'بازار-کامپیوتر-چاراویماق',
            'state_id' => 10,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 190,
            'name' => 'شبستر',
            'alias' => 'بازار-کامپیوتر-شبستر',
            'state_id' => 10,
            'ordering' => 9,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 191,
            'name' => 'عجب شیر',
            'alias' => 'بازار-کامپیوتر-عجب-شیر',
            'state_id' => 10,
            'ordering' => 10,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 192,
            'name' => 'کلیبر',
            'alias' => 'بازار-کامپیوتر-کلیبر',
            'state_id' => 10,
            'ordering' => 11,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 193,
            'name' => 'مراغه',
            'alias' => 'بازار-کامپیوتر-مراغه',
            'state_id' => 10,
            'ordering' => 12,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 194,
            'name' => 'مرند',
            'alias' => 'بازار-کامپیوتر-مرند',
            'state_id' => 10,
            'ordering' => 13,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 195,
            'name' => 'ملکان',
            'alias' => 'بازار-کامپیوتر-ملکان',
            'state_id' => 10,
            'ordering' => 14,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 196,
            'name' => 'میانه',
            'alias' => 'بازار-کامپیوتر-میانه',
            'state_id' => 10,
            'ordering' => 15,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 197,
            'name' => 'ورزقان',
            'alias' => 'بازار-کامپیوتر-ورزقان',
            'state_id' => 10,
            'ordering' => 16,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 198,
            'name' => 'هریس',
            'alias' => 'بازار-کامپیوتر-هریس',
            'state_id' => 10,
            'ordering' => 17,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 199,
            'name' => 'هشترود',
            'alias' => 'بازار-کامپیوتر-هشترود',
            'state_id' => 10,
            'ordering' => 19,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 200,
            'name' => 'سراب',
            'alias' => 'بازار-کامپیوتر-سراب',
            'state_id' => 10,
            'ordering' => 18,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 201,
            'name' => 'ارومیه',
            'alias' => 'بازار-کامپیوتر-ارومیه',
            'state_id' => 11,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 202,
            'name' => 'اشنویه',
            'alias' => 'بازار-کامپیوتر-اشنویه',
            'state_id' => 11,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 203,
            'name' => 'بوکان',
            'alias' => 'بازار-کامپیوتر-بوکان',
            'state_id' => 11,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 204,
            'name' => 'پیرانشهر',
            'alias' => 'بازار-کامپیوتر-پیرانشهر',
            'state_id' => 11,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 205,
            'name' => 'تکاب',
            'alias' => 'بازار-کامپیوتر-تکاب',
            'state_id' => 11,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 206,
            'name' => 'چالدران',
            'alias' => 'بازار-کامپیوتر-چالدران',
            'state_id' => 11,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 207,
            'name' => 'خوی',
            'alias' => 'بازار-کامپیوتر-خوی',
            'state_id' => 11,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 208,
            'name' => 'سردشت',
            'alias' => 'بازار-کامپیوتر-سردشت',
            'state_id' => 11,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 209,
            'name' => 'سلماس',
            'alias' => 'بازار-کامپیوتر-سلماس',
            'state_id' => 11,
            'ordering' => 9,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 210,
            'name' => 'شاهین دژ',
            'alias' => 'بازار-کامپیوتر-شاهین-دژ',
            'state_id' => 11,
            'ordering' => 10,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 211,
            'name' => 'ماکو',
            'alias' => 'بازار-کامپیوتر-ماکو',
            'state_id' => 11,
            'ordering' => 11,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 212,
            'name' => 'مهاباد',
            'alias' => 'بازار-کامپیوتر-مهاباد',
            'state_id' => 11,
            'ordering' => 12,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 213,
            'name' => 'میاندوآب',
            'alias' => 'بازار-کامپیوتر-میاندوآب',
            'state_id' => 11,
            'ordering' => 13,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 214,
            'name' => 'نقده',
            'alias' => 'بازار-کامپیوتر-نقده',
            'state_id' => 11,
            'ordering' => 14,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 215,
            'name' => 'اردبیل',
            'alias' => 'بازار-کامپیوتر-اردبیل',
            'state_id' => 12,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 216,
            'name' => 'بیله سوار',
            'alias' => 'بازار-کامپیوتر-بیله-سوار',
            'state_id' => 12,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 217,
            'name' => 'پارس آباد',
            'alias' => 'بازار-کامپیوتر-پارس-آباد',
            'state_id' => 12,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 218,
            'name' => 'خلخال',
            'alias' => 'بازار-کامپیوتر-خلخال',
            'state_id' => 12,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 219,
            'name' => 'کوثر',
            'alias' => 'بازار-کامپیوتر-کوثر',
            'state_id' => 12,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 220,
            'name' => 'گرمی',
            'alias' => 'بازار-کامپیوتر-گرمی',
            'state_id' => 12,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 221,
            'name' => 'مشکین شهر',
            'alias' => 'بازار-کامپیوتر-مشکین-شهر',
            'state_id' => 12,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 222,
            'name' => 'نمین',
            'alias' => 'بازار-کامپیوتر-نمین',
            'state_id' => 12,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 223,
            'name' => 'نیر',
            'alias' => 'بازار-کامپیوتر-نیر',
            'state_id' => 12,
            'ordering' => 9,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 224,
            'name' => 'ابهر',
            'alias' => 'بازار-کامپیوتر-ابهر',
            'state_id' => 20,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 225,
            'name' => 'ایجرود',
            'alias' => 'بازار-کامپیوتر-ایجرود',
            'state_id' => 20,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 226,
            'name' => 'خدابنده',
            'alias' => 'بازار-کامپیوتر-خدابنده',
            'state_id' => 20,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 227,
            'name' => 'خرمدره',
            'alias' => 'بازار-کامپیوتر-خرمدره',
            'state_id' => 20,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 228,
            'name' => 'زنجان',
            'alias' => 'بازار-کامپیوتر-زنجان',
            'state_id' => 20,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 229,
            'name' => 'طارم',
            'alias' => 'بازار-کامپیوتر-طارم',
            'state_id' => 20,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 230,
            'name' => 'ماه نشان',
            'alias' => 'بازار-کامپیوتر-ماه-نشان',
            'state_id' => 20,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 231,
            'name' => 'بانه',
            'alias' => 'بازار-کامپیوتر-بانه',
            'state_id' => 25,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 232,
            'name' => 'بیجار',
            'alias' => 'بازار-کامپیوتر-بیجار',
            'state_id' => 25,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 233,
            'name' => 'دیواندره',
            'alias' => 'بازار-کامپیوتر-دیواندره',
            'state_id' => 25,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 234,
            'name' => 'سروآباد',
            'alias' => 'بازار-کامپیوتر-سروآباد',
            'state_id' => 25,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 236,
            'name' => 'سقز',
            'alias' => 'بازار-کامپیوتر-سقز',
            'state_id' => 25,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 237,
            'name' => 'سنندج',
            'alias' => 'بازار-کامپیوتر-سنندج',
            'state_id' => 25,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 238,
            'name' => 'قروه',
            'alias' => 'بازار-کامپیوتر-قروه',
            'state_id' => 25,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 239,
            'name' => 'کامیارن',
            'alias' => 'بازار-کامپیوتر-کامیارن',
            'state_id' => 25,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 240,
            'name' => 'مریوان',
            'alias' => 'بازار-کامپیوتر-مریوان',
            'state_id' => 25,
            'ordering' => 9,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 243,
            'name' => 'اردستان',
            'alias' => 'بازار-کامپیوتر-اردستان',
            'state_id' => 5,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 244,
            'name' => 'اصفهان',
            'alias' => 'بازار-کامپیوتر-اصفهان',
            'state_id' => 5,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 246,
            'name' => 'خمینی شهر',
            'alias' => 'بازار-کامپیوتر-خمینی-شهر',
            'state_id' => 5,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 247,
            'name' => 'خوانسار',
            'alias' => 'بازار-کامپیوتر-خوانسار',
            'state_id' => 5,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 248,
            'name' => 'زرین شهر',
            'alias' => 'بازار-کامپیوتر-زرین-شهر',
            'state_id' => 5,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 249,
            'name' => 'سمیرم',
            'alias' => 'بازار-کامپیوتر-سمیرم',
            'state_id' => 5,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 250,
            'name' => 'شهرضا',
            'alias' => 'بازار-کامپیوتر-شهرضا',
            'state_id' => 5,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 251,
            'name' => 'فریدن',
            'alias' => 'بازار-کامپیوتر-فریدن',
            'state_id' => 5,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 252,
            'name' => 'فریدونشهر',
            'alias' => 'بازار-کامپیوتر-فریدونشهر',
            'state_id' => 5,
            'ordering' => 9,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 253,
            'name' => 'فلاورجان',
            'alias' => 'بازار-کامپیوتر-فلاورجان',
            'state_id' => 5,
            'ordering' => 10,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 254,
            'name' => 'کاشان',
            'alias' => 'بازار-کامپیوتر-کاشان',
            'state_id' => 5,
            'ordering' => 11,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 255,
            'name' => 'گلپایگان',
            'alias' => 'بازار-کامپیوتر-گلپایگان',
            'state_id' => 5,
            'ordering' => 12,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 256,
            'name' => 'مبارکه',
            'alias' => 'بازار-کامپیوتر-مبارکه',
            'state_id' => 5,
            'ordering' => 13,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 257,
            'name' => 'میمه',
            'alias' => 'بازار-کامپیوتر-میمه',
            'state_id' => 5,
            'ordering' => 14,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 258,
            'name' => 'نائین',
            'alias' => 'بازار-کامپیوتر-نائین',
            'state_id' => 5,
            'ordering' => 15,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 259,
            'name' => 'نجف آباد',
            'alias' => 'بازار-کامپیوتر-نجف-آباد',
            'state_id' => 5,
            'ordering' => 16,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 260,
            'name' => 'نطنز',
            'alias' => 'بازار-کامپیوتر-نطنز',
            'state_id' => 5,
            'ordering' => 17,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 261,
            'name' => 'اردل',
            'alias' => 'بازار-کامپیوتر-اردل',
            'state_id' => 16,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 262,
            'name' => 'بروجن',
            'alias' => 'بازار-کامپیوتر-بروجن',
            'state_id' => 16,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 264,
            'name' => 'شهرکرد',
            'alias' => 'بازار-کامپیوتر-شهرکرد',
            'state_id' => 16,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 265,
            'name' => 'فارسان',
            'alias' => 'بازار-کامپیوتر-فارسان',
            'state_id' => 16,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 266,
            'name' => 'کوهرنگ',
            'alias' => 'بازار-کامپیوتر-کوهرنگ',
            'state_id' => 16,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 267,
            'name' => 'لردگان',
            'alias' => 'بازار-کامپیوتر-لردگان',
            'state_id' => 16,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 268,
            'name' => 'بافت',
            'alias' => 'بازار-کامپیوتر-بافت',
            'state_id' => 9,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 269,
            'name' => 'بردسیر',
            'alias' => 'بازار-کامپیوتر-بردسیر',
            'state_id' => 9,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 270,
            'name' => 'بم',
            'alias' => 'بازار-کامپیوتر-بم',
            'state_id' => 9,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 271,
            'name' => 'جیرفت',
            'alias' => 'بازار-کامپیوتر-جیرفت',
            'state_id' => 9,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 272,
            'name' => 'راور',
            'alias' => 'بازار-کامپیوتر-راور',
            'state_id' => 9,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 273,
            'name' => 'رفسنجان',
            'alias' => 'بازار-کامپیوتر-رفسنجان',
            'state_id' => 9,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 274,
            'name' => 'زرند',
            'alias' => 'بازار-کامپیوتر-زرند',
            'state_id' => 9,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 275,
            'name' => 'سیرجان',
            'alias' => 'بازار-کامپیوتر-سیرجان',
            'state_id' => 9,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 276,
            'name' => 'شهر بابک',
            'alias' => 'بازار-کامپیوتر-شهر-بابک',
            'state_id' => 9,
            'ordering' => 9,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 277,
            'name' => 'عنبر آباد',
            'alias' => 'بازار-کامپیوتر-عنبر-آباد',
            'state_id' => 9,
            'ordering' => 10,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 278,
            'name' => 'کرمان',
            'alias' => 'بازار-کامپیوتر-کرمان',
            'state_id' => 9,
            'ordering' => 11,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 279,
            'name' => 'کهنوج',
            'alias' => 'بازار-کامپیوتر-کهنوج',
            'state_id' => 9,
            'ordering' => 12,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 280,
            'name' => 'منوجان',
            'alias' => 'بازار-کامپیوتر-منوجان',
            'state_id' => 9,
            'ordering' => 13,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 281,
            'name' => 'آشتیان',
            'alias' => 'بازار-کامپیوتر-آشتیان',
            'state_id' => 2,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 282,
            'name' => 'اراک',
            'alias' => 'بازار-کامپیوتر-اراک',
            'state_id' => 2,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 283,
            'name' => 'تفرش',
            'alias' => 'بازار-کامپیوتر-تفرش',
            'state_id' => 2,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 284,
            'name' => 'خمین',
            'alias' => 'بازار-کامپیوتر-خمین',
            'state_id' => 2,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 285,
            'name' => 'دلیجان',
            'alias' => 'بازار-کامپیوتر-دلیجان',
            'state_id' => 2,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 286,
            'name' => 'زرندیه',
            'alias' => 'بازار-کامپیوتر-زرندیه',
            'state_id' => 2,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 287,
            'name' => 'ساوه',
            'alias' => 'بازار-کامپیوتر-ساوه',
            'state_id' => 2,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 288,
            'name' => 'شازند',
            'alias' => 'بازار-کامپیوتر-شازند',
            'state_id' => 2,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 289,
            'name' => 'کمیجان',
            'alias' => 'بازار-کامپیوتر-کمیجان',
            'state_id' => 2,
            'ordering' => 9,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 290,
            'name' => 'محلات',
            'alias' => 'بازار-کامپیوتر-محلات',
            'state_id' => 2,
            'ordering' => 10,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 291,
            'name' => 'ابرکوه',
            'alias' => 'بازار-کامپیوتر-ابرکوه',
            'state_id' => 32,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 292,
            'name' => 'اردکان',
            'alias' => 'بازار-کامپیوتر-اردکان',
            'state_id' => 32,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 293,
            'name' => 'بافق',
            'alias' => 'بازار-کامپیوتر-بافق',
            'state_id' => 32,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 294,
            'name' => 'تفت',
            'alias' => 'بازار-کامپیوتر-تفت',
            'state_id' => 32,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 295,
            'name' => 'خاتم',
            'alias' => 'بازار-کامپیوتر-خاتم',
            'state_id' => 32,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 296,
            'name' => 'صدوق',
            'alias' => 'بازار-کامپیوتر-صدوق',
            'state_id' => 32,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 297,
            'name' => 'طبس',
            'alias' => 'بازار-کامپیوتر-طبس',
            'state_id' => 32,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 298,
            'name' => 'مهریز',
            'alias' => 'بازار-کامپیوتر-مهریز',
            'state_id' => 32,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 299,
            'name' => 'میبد',
            'alias' => 'بازار-کامپیوتر-میبد',
            'state_id' => 32,
            'ordering' => 9,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 300,
            'name' => 'یزد',
            'alias' => 'بازار-کامپیوتر-یزد',
            'state_id' => 32,
            'ordering' => 10,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 301,
            'name' => 'آبیک',
            'alias' => 'بازار-کامپیوتر-آبیک',
            'state_id' => 23,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 302,
            'name' => 'بوئین زهرا',
            'alias' => 'بازار-کامپیوتر-بوئین-زهرا',
            'state_id' => 23,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 303,
            'name' => 'تاکستان',
            'alias' => 'بازار-کامپیوتر-تاکستان',
            'state_id' => 23,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 304,
            'name' => 'قزوین',
            'alias' => 'بازار-کامپیوتر-قزوین',
            'state_id' => 23,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 305,
            'name' => 'آزاد شهر',
            'alias' => 'بازار-کامپیوتر-آزاد-شهر',
            'state_id' => 28,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 306,
            'name' => 'آق قلا',
            'alias' => 'بازار-کامپیوتر-آق-قلا',
            'state_id' => 28,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 307,
            'name' => 'بندر ترکمن',
            'alias' => 'بازار-کامپیوتر-بندر-ترکمن',
            'state_id' => 28,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 308,
            'name' => 'بندر گز',
            'alias' => 'بازار-کامپیوتر-بندر-گز',
            'state_id' => 28,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 309,
            'name' => 'رامیان',
            'alias' => 'بازار-کامپیوتر-رامیان',
            'state_id' => 28,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 310,
            'name' => 'علی آباد',
            'alias' => 'بازار-کامپیوتر-علی-آباد',
            'state_id' => 28,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 311,
            'name' => 'کردکوی',
            'alias' => 'بازار-کامپیوتر-کردکوی',
            'state_id' => 28,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 312,
            'name' => 'کلاله',
            'alias' => 'بازار-کامپیوتر-کلاله',
            'state_id' => 28,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 313,
            'name' => 'گرگان',
            'alias' => 'بازار-کامپیوتر-گرگان',
            'state_id' => 28,
            'ordering' => 9,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 314,
            'name' => 'گنبد کاووس',
            'alias' => 'بازار-کامپیوتر-گنبد-کاووس',
            'state_id' => 28,
            'ordering' => 10,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 315,
            'name' => 'مینو دشت',
            'alias' => 'بازار-کامپیوتر-مینو-دشت',
            'state_id' => 28,
            'ordering' => 11,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 316,
            'name' => 'آستارا',
            'alias' => 'بازار-کامپیوتر-آستارا',
            'state_id' => 3,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 318,
            'name' => 'آستانه',
            'alias' => 'بازار-کامپیوتر-آستانه',
            'state_id' => 3,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 319,
            'name' => 'املش',
            'alias' => 'بازار-کامپیوتر-املش',
            'state_id' => 3,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 320,
            'name' => 'بندر انزلی',
            'alias' => 'بازار-کامپیوتر-بندر-انزلی',
            'state_id' => 3,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 321,
            'name' => 'رشت',
            'alias' => 'بازار-کامپیوتر-رشت',
            'state_id' => 3,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 322,
            'name' => 'رضوانشهر',
            'alias' => 'بازار-کامپیوتر-رضوانشهر',
            'state_id' => 3,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 325,
            'name' => 'رودبار',
            'alias' => 'بازار-کامپیوتر-رودبار',
            'state_id' => 3,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 326,
            'name' => 'رودسر',
            'alias' => 'بازار-کامپیوتر-رودسر',
            'state_id' => 3,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 327,
            'name' => 'سیاهکل',
            'alias' => 'بازار-کامپیوتر-سیاهکل',
            'state_id' => 3,
            'ordering' => 9,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 328,
            'name' => 'شفت',
            'alias' => 'بازار-کامپیوتر-شفت',
            'state_id' => 3,
            'ordering' => 10,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 329,
            'name' => 'صومعه سرا',
            'alias' => 'بازار-کامپیوتر-صومعه-سرا',
            'state_id' => 3,
            'ordering' => 11,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 330,
            'name' => 'تالش',
            'alias' => 'بازار-کامپیوتر-تالش',
            'state_id' => 3,
            'ordering' => 12,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 331,
            'name' => 'فومن',
            'alias' => 'بازار-کامپیوتر-فومن',
            'state_id' => 3,
            'ordering' => 13,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 332,
            'name' => 'لاهیجان',
            'alias' => 'بازار-کامپیوتر-لاهیجان',
            'state_id' => 3,
            'ordering' => 14,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 333,
            'name' => 'لنگرود',
            'alias' => 'بازار-کامپیوتر-لنگرود',
            'state_id' => 3,
            'ordering' => 15,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 334,
            'name' => 'ماسال',
            'alias' => 'بازار-کامپیوتر-ماسال',
            'state_id' => 3,
            'ordering' => 16,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 335,
            'name' => 'آمل',
            'alias' => 'بازار-کامپیوتر-آمل',
            'state_id' => 6,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 337,
            'name' => 'بابل',
            'alias' => 'بازار-کامپیوتر-بابل',
            'state_id' => 6,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 338,
            'name' => 'بابلسر',
            'alias' => 'بازار-کامپیوتر-بابلسر',
            'state_id' => 6,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 339,
            'name' => 'بهشهر',
            'alias' => 'بازار-کامپیوتر-بهشهر',
            'state_id' => 6,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 340,
            'name' => 'تنکابن',
            'alias' => 'بازار-کامپیوتر-تنکابن',
            'state_id' => 6,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 341,
            'name' => 'جویبار',
            'alias' => 'بازار-کامپیوتر-جویبار',
            'state_id' => 6,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 342,
            'name' => 'چالوس',
            'alias' => 'بازار-کامپیوتر-چالوس',
            'state_id' => 6,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 343,
            'name' => 'رامسر',
            'alias' => 'بازار-کامپیوتر-رامسر',
            'state_id' => 6,
            'ordering' => 9,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 344,
            'name' => 'ساری',
            'alias' => 'بازار-کامپیوتر-ساری',
            'state_id' => 6,
            'ordering' => 10,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 345,
            'name' => 'سوادکوه',
            'alias' => 'بازار-کامپیوتر-سوادکوه',
            'state_id' => 6,
            'ordering' => 11,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 346,
            'name' => 'قائم شهر',
            'alias' => 'بازار-کامپیوتر-قائم-شهر',
            'state_id' => 6,
            'ordering' => 12,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 347,
            'name' => 'محمودآباد',
            'alias' => 'بازار-کامپیوتر-محمودآباد',
            'state_id' => 6,
            'ordering' => 13,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 348,
            'name' => 'نکا',
            'alias' => 'بازار-کامپیوتر-نکا',
            'state_id' => 6,
            'ordering' => 16,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 349,
            'name' => 'نور',
            'alias' => 'بازار-کامپیوتر-نور',
            'state_id' => 6,
            'ordering' => 15,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 350,
            'name' => 'نوشهر',
            'alias' => 'بازار-کامپیوتر-نوشهر',
            'state_id' => 6,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 351,
            'name' => 'آسارا',
            'alias' => 'بازار-کامپیوتر-آسارا',
            'state_id' => 13,
            'ordering' => 1,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 352,
            'name' => 'اشتهارد',
            'alias' => 'بازار-کامپیوتر-اشتهارد',
            'state_id' => 13,
            'ordering' => 2,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 353,
            'name' => 'چهارباغ',
            'alias' => 'بازار-کامپیوتر-چهارباغ',
            'state_id' => 13,
            'ordering' => 3,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 354,
            'name' => 'هشتگرد',
            'alias' => 'بازار-کامپیوتر-هشتگرد',
            'state_id' => 13,
            'ordering' => 4,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 355,
            'name' => 'طالقان',
            'alias' => 'بازار-کامپیوتر-طالقان',
            'state_id' => 13,
            'ordering' => 5,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 356,
            'name' => 'کرج',
            'alias' => 'بازار-کامپیوتر-کرج',
            'state_id' => 13,
            'ordering' => 6,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 357,
            'name' => 'کمال شهر',
            'alias' => 'بازار-کامپیوتر-کمال-شهر',
            'state_id' => 13,
            'ordering' => 7,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 358,
            'name' => 'کوهسار',
            'alias' => 'بازار-کامپیوتر-کوهسار',
            'state_id' => 13,
            'ordering' => 8,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 359,
            'name' => 'گرمدره',
            'alias' => 'بازار-کامپیوتر-گرمدره',
            'state_id' => 13,
            'ordering' => 9,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 360,
            'name' => 'ماهدشت',
            'alias' => 'بازار-کامپیوتر-ماهدشت',
            'state_id' => 13,
            'ordering' => 10,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 361,
            'name' => 'محمد شهر',
            'alias' => 'بازار-کامپیوتر-محمد-شهر',
            'state_id' => 13,
            'ordering' => 11,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 362,
            'name' => 'مشکین دشت',
            'alias' => 'بازار-کامپیوتر-مشکین-دشت',
            'state_id' => 13,
            'ordering' => 12,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 363,
            'name' => 'نظر آباد',
            'alias' => 'بازار-کامپیوتر-نظر-آباد',
            'state_id' => 13,
            'ordering' => 13,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 365,
            'name' => 'تهران',
            'alias' => 'بازار-کامپیوتر-تهران',
            'state_id' => 1,
            'ordering' => 13,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 366,
            'name' => 'پیشوا',
            'alias' => 'بازار-کامپیوتر-پیشوا',
            'state_id' => 1,
            'ordering' => 14,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 367,
            'name' => 'ملارد',
            'alias' => 'بازار-کامپیوتر-ملارد',
            'state_id' => 1,
            'ordering' => 15,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 368,
            'name' => 'بهارستان',
            'alias' => 'بازار-کامپیوتر-بهارستان',
            'state_id' => 1,
            'ordering' => 16,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 369,
            'name' => 'تربت حیدریه',
            'alias' => 'بازار-کامپیوتر-تربت-حیدریه',
            'state_id' => 8,
            'ordering' => 20,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 370,
            'name' => 'اسلام آباد غرب',
            'alias' => 'بازار-کامپیوتر-اسلام-آباد-غرب',
            'state_id' => 25,
            'ordering' => 10,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 371,
            'name' => 'هویزه',
            'alias' => 'بازار-کامپیوتر-هویزه',
            'state_id' => 19,
            'ordering' => 18,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 372,
            'name' => 'شاهین شهر',
            'alias' => 'بازار-کامپیوتر-شاهین-شهر',
            'state_id' => 5,
            'ordering' => 12,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 373,
            'name' => 'عسلویه',
            'alias' => 'بازار-کامپیوتر-عسلویه',
            'state_id' => 15,
            'ordering' => 9,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 374,
            'name' => 'اسلام آباد',
            'alias' => 'بازار-کامپیوتر-اسلام-آباد',
            'state_id' => 26,
            'ordering' => 11,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 375,
            'name' => 'فریدونکنار',
            'alias' => 'بازار-کامپیوتر-فریدونکنار',
            'state_id' => 6,
            'ordering' => 14,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 376,
            'name' => 'رویان',
            'alias' => 'بازار-کامپیوتر-رویان',
            'state_id' => 6,
            'ordering' => 17,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 377,
            'name' => 'سده',
            'alias' => 'بازار-کامپیوتر-سده',
            'state_id' => 5,
            'ordering' => 17,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 378,
            'name' => 'پردیس',
            'alias' => 'بازار-کامپیوتر-پردیس',
            'state_id' => 1,
            'ordering' => 15,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 379,
            'name' => 'لواسان',
            'alias' => 'بازار-کامپیوتر-لواسان',
            'state_id' => 1,
            'ordering' => 16,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 382,
            'name' => 'چادگان',
            'alias' => 'بازار-کامپیوتر-چادگان',
            'state_id' => 5,
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ], [
            'id' => 383,
            'name' => 'دیواندره',
            'alias' => 'بازار-کامپیوتر-دیواندره',
            'state_id' => 25,
            'ordering' => 0,
            'status' => 'p',
            'created_at' => $now,
            'updated_at' => $now
        ]]);
    }
}
