<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateDistrictsTable extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up(): void
    {
		Schema::create('api_districts', function (Blueprint $table) {
			$table->increments('id');
			$table->unsignedInteger('city_id');
			$table->string('name');
			$table->string('slug');
			$table->string('slug_alt');
			$table->string('status', 1)->default('u');

			$table->foreign('city_id')->references('id')->on('api_cities');
		});

		DB::table('api_districts')->insert([[
			'id' => 1,
			'city_id' => 365,
			'name' => 'آبشار',
			'slug' => 'abshar',
			'slug_alt' => 'abshar',
			'status' => 'p'
		], [
			'id' => 2,
			'city_id' => 365,
			'name' => 'آبشار تهران',
			'slug' => 'abshar-tehran',
			'slug_alt' => 'abshar-tehran',
			'status' => 'p'
		], [
			'id' => 3,
			'city_id' => 365,
			'name' => 'آجودانیه',
			'slug' => 'ajoodanieh',
			'slug_alt' => 'ajudaniye',
			'status' => 'p'
		], [
			'id' => 4,
			'city_id' => 365,
			'name' => 'آذربایجان',
			'slug' => 'azarbaijan',
			'slug_alt' => 'azerbaijan',
			'status' => 'p'
		], [
			'id' => 5,
			'city_id' => 365,
			'name' => 'آذری',
			'slug' => 'azari',
			'slug_alt' => 'azari',
			'status' => 'p'
		], [
			'id' => 6,
			'city_id' => 365,
			'name' => 'آرارات',
			'slug' => 'ararat',
			'slug_alt' => 'ararat',
			'status' => 'p'
		], [
			'id' => 7,
			'city_id' => 365,
			'name' => 'آرژانتین',
			'slug' => 'arjantin',
			'slug_alt' => 'arjantin',
			'status' => 'p'
		], [
			'id' => 8,
			'city_id' => 365,
			'name' => 'آسمان',
			'slug' => 'aseman',
			'slug_alt' => 'aseman',
			'status' => 'p'
		], [
			'id' => 9,
			'city_id' => 365,
			'name' => 'آشتیانی',
			'slug' => 'ashtiyani',
			'slug_alt' => 'ashtiyani',
			'status' => 'p'
		], [
			'id' => 10,
			'city_id' => 365,
			'name' => 'آهنگ',
			'slug' => 'ahang',
			'slug_alt' => 'ahang',
			'status' => 'p'
		], [
			'id' => 11,
			'city_id' => 365,
			'name' => 'اباذر',
			'slug' => 'aboozar',
			'slug_alt' => 'abazar',
			'status' => 'p'
		], [
			'id' => 12,
			'city_id' => 365,
			'name' => 'ابراهیم آباد',
			'slug' => 'ebrahim-abad',
			'slug_alt' => 'ebrahimabad',
			'status' => 'p'
		], [
			'id' => 13,
			'city_id' => 365,
			'name' => 'ابن بابویه',
			'slug' => 'ebn-babevayh',
			'slug_alt' => 'ebn-babevayh',
			'status' => 'p'
		], [
			'id' => 14,
			'city_id' => 365,
		'name' => 'ابوذر (منطقه ۱۵)',
			'slug' => 'abouzar',
			'slug_alt' => 'abuzar',
			'status' => 'p'
		], [
			'id' => 15,
			'city_id' => 365,
			'name' => 'اتابک',
			'slug' => 'atabak',
			'slug_alt' => 'atabak',
			'status' => 'p'
		], [
			'id' => 16,
			'city_id' => 365,
			'name' => 'اتحاد',
			'slug' => 'etehad',
			'slug_alt' => 'etehad',
			'status' => 'p'
		], [
			'id' => 17,
			'city_id' => 365,
			'name' => 'اختیاریه',
			'slug' => 'ekhtiyariyeh',
			'slug_alt' => 'ekhtiarieh',
			'status' => 'p'
		], [
			'id' => 18,
			'city_id' => 365,
			'name' => 'اراج',
			'slug' => 'araj',
			'slug_alt' => 'araj',
			'status' => 'p'
		], [
			'id' => 19,
			'city_id' => 365,
			'name' => 'ارامنه',
			'slug' => 'aramaneh',
			'slug_alt' => 'aramaneh',
			'status' => 'p'
		], [
			'id' => 20,
			'city_id' => 365,
			'name' => 'ارم',
			'slug' => 'eram',
			'slug_alt' => 'eram',
			'status' => 'p'
		], [
			'id' => 21,
			'city_id' => 365,
			'name' => 'ازگل',
			'slug' => 'ozgol',
			'slug_alt' => 'ozgol',
			'status' => 'p'
		], [
			'id' => 22,
			'city_id' => 365,
			'name' => 'استاد معین',
			'slug' => 'ostad-moein',
			'slug_alt' => 'ostad-moein',
			'status' => 'p'
		], [
			'id' => 23,
			'city_id' => 365,
			'name' => 'استخر',
			'slug' => 'estakhr',
			'slug_alt' => 'estakhr',
			'status' => 'p'
		], [
			'id' => 24,
			'city_id' => 365,
			'name' => 'اسفندیاری',
			'slug' => 'esfandyari',
			'slug_alt' => 'esfandiyari',
			'status' => 'p'
		], [
			'id' => 25,
			'city_id' => 365,
			'name' => 'اسکندری',
			'slug' => 'eskandari',
			'slug_alt' => 'eskandari',
			'status' => 'p'
		], [
			'id' => 26,
			'city_id' => 365,
			'name' => 'افسریه',
			'slug' => 'afsariyeh',
			'slug_alt' => 'afsariyeh',
			'status' => 'p'
		], [
			'id' => 27,
			'city_id' => 365,
			'name' => 'اقدسیه',
			'slug' => 'aghdasieh',
			'slug_alt' => 'aqdasiyeh',
			'status' => 'p'
		], [
			'id' => 28,
			'city_id' => 365,
			'name' => 'اکباتان',
			'slug' => 'ekbatan',
			'slug_alt' => 'ekbatan',
			'status' => 'p'
		], [
			'id' => 29,
			'city_id' => 365,
			'name' => 'المهدی',
			'slug' => 'almahdi',
			'slug_alt' => 'almahdi',
			'status' => 'p'
		], [
			'id' => 30,
			'city_id' => 365,
			'name' => 'الهیه',
			'slug' => 'elahiyeh',
			'slug_alt' => 'elahiyeh',
			'status' => 'p'
		], [
			'id' => 31,
			'city_id' => 365,
			'name' => 'امامت',
			'slug' => 'tehran-emamat',
			'slug_alt' => 'tehran-emamat',
			'status' => 'p'
		], [
			'id' => 32,
			'city_id' => 365,
		'name' => 'امامزاده حسن(ع)',
			'slug' => 'imamzadeh-hasan',
			'slug_alt' => 'imamzadeh-hasan',
			'status' => 'p'
		], [
			'id' => 33,
			'city_id' => 365,
			'name' => 'امامزاده قاسم',
			'slug' => 'emamzade-ghasem',
			'slug_alt' => 'emamzadeh-ghasem',
			'status' => 'p'
		], [
			'id' => 34,
			'city_id' => 365,
		'name' => 'امام حسین(ع)',
			'slug' => 'emam-hossein',
			'slug_alt' => 'imam-hossein',
			'status' => 'p'
		], [
			'id' => 35,
			'city_id' => 365,
		'name' => 'امام سجاد(ع)',
			'slug' => 'imam-sajjad',
			'slug_alt' => 'imam-sajjad',
			'status' => 'p'
		], [
			'id' => 36,
			'city_id' => 365,
			'name' => 'امانیه',
			'slug' => 'amaniyeh',
			'slug_alt' => 'amaniyeh',
			'status' => 'p'
		], [
			'id' => 37,
			'city_id' => 365,
			'name' => 'امیرآباد',
			'slug' => 'amir-abad',
			'slug_alt' => 'amir-abad',
			'status' => 'p'
		], [
			'id' => 38,
			'city_id' => 365,
			'name' => 'امیر بهادر',
			'slug' => 'amir-bahador',
			'slug_alt' => 'amir-bahador',
			'status' => 'p'
		], [
			'id' => 39,
			'city_id' => 365,
			'name' => 'امیریه',
			'slug' => 'amiriyeh',
			'slug_alt' => 'amiriyeh',
			'status' => 'p'
		], [
			'id' => 40,
			'city_id' => 365,
			'name' => 'امین حضور',
			'slug' => 'aminhozour',
			'slug_alt' => 'aminhozour',
			'status' => 'p'
		], [
			'id' => 41,
			'city_id' => 365,
			'name' => 'اندیشه',
			'slug' => 'andisheh',
			'slug_alt' => 'andisheh',
			'status' => 'p'
		], [
			'id' => 42,
			'city_id' => 365,
			'name' => 'اوقاف',
			'slug' => 'oghaf',
			'slug_alt' => 'oghaf',
			'status' => 'p'
		], [
			'id' => 43,
			'city_id' => 365,
			'name' => 'اوین',
			'slug' => 'evin',
			'slug_alt' => 'evin',
			'status' => 'p'
		], [
			'id' => 44,
			'city_id' => 365,
			'name' => 'ایران',
			'slug' => 'tehran-iran',
			'slug_alt' => 'tehran-iran',
			'status' => 'p'
		], [
			'id' => 45,
			'city_id' => 365,
			'name' => 'ایرانشهر',
			'slug' => 'iranshahr',
			'slug_alt' => 'iran-shahr',
			'status' => 'p'
		], [
			'id' => 46,
			'city_id' => 365,
			'name' => 'ایوانک',
			'slug' => 'eivanak',
			'slug_alt' => 'eivanak',
			'status' => 'p'
		], [
			'id' => 47,
			'city_id' => 365,
			'name' => 'ائمه اطهار',
			'slug' => 'farah-abad',
			'slug_alt' => 'aemmeh-ye-athaar',
			'status' => 'p'
		], [
			'id' => 48,
			'city_id' => 365,
			'name' => 'بازار',
			'slug' => 'bazaar',
			'slug_alt' => 'bazaar',
			'status' => 'p'
		], [
			'id' => 49,
			'city_id' => 365,
			'name' => 'باغ آذری',
			'slug' => 'baq-e-azari',
			'slug_alt' => 'bagh-azari',
			'status' => 'p'
		], [
			'id' => 50,
			'city_id' => 365,
			'name' => 'باغ خزانه',
			'slug' => 'bagh-khazaneh',
			'slug_alt' => 'bagh-khazaneh',
			'status' => 'p'
		], [
			'id' => 51,
			'city_id' => 365,
			'name' => 'باغ رضوان',
			'slug' => 'baq-e-rezavan',
			'slug_alt' => 'bagh-rezvan',
			'status' => 'p'
		], [
			'id' => 52,
			'city_id' => 365,
			'name' => 'باغ فردوس',
			'slug' => 'bagh-ferdows',
			'slug_alt' => 'bagh-ferdows',
			'status' => 'p'
		], [
			'id' => 53,
			'city_id' => 365,
			'name' => 'باغ فیض',
			'slug' => 'bagh-feyz',
			'slug_alt' => 'bagh-feyz',
			'status' => 'p'
		], [
			'id' => 54,
			'city_id' => 365,
			'name' => 'بریانک',
			'slug' => 'beryanak',
			'slug_alt' => 'beryanak',
			'status' => 'p'
		], [
			'id' => 55,
			'city_id' => 365,
			'name' => 'بلوار کشاورز',
			'slug' => 'bolvar-e-keshavarz',
			'slug_alt' => 'keshavarz-boulevard',
			'status' => 'p'
		], [
			'id' => 56,
			'city_id' => 365,
			'name' => 'بلورسازی',
			'slug' => 'bolursazi',
			'slug_alt' => 'bolursazi',
			'status' => 'p'
		], [
			'id' => 57,
			'city_id' => 365,
			'name' => 'بومهن',
			'slug' => 'boomehen',
			'slug_alt' => 'bumehen',
			'status' => 'p'
		], [
			'id' => 58,
			'city_id' => 365,
			'name' => 'بهار',
			'slug' => 'bahar',
			'slug_alt' => 'bahar',
			'status' => 'p'
		], [
			'id' => 59,
			'city_id' => 365,
			'name' => 'بهاران',
			'slug' => 'baharan',
			'slug_alt' => 'baharan',
			'status' => 'p'
		], [
			'id' => 60,
			'city_id' => 365,
			'name' => 'بهارستان',
			'slug' => 'baharestan',
			'slug_alt' => 'baharestan',
			'status' => 'p'
		], [
			'id' => 61,
			'city_id' => 365,
			'name' => 'بهجت آباد',
			'slug' => 'behjat-abad',
			'slug_alt' => 'behjat-abad',
			'status' => 'p'
		], [
			'id' => 62,
			'city_id' => 365,
			'name' => 'بهداشت',
			'slug' => 'behdasht',
			'slug_alt' => 'behdasht',
			'status' => 'p'
		], [
			'id' => 63,
			'city_id' => 365,
			'name' => 'بهمن یار',
			'slug' => 'bahman-yar',
			'slug_alt' => 'bahmanyar',
			'status' => 'p'
		], [
			'id' => 64,
			'city_id' => 365,
			'name' => 'بیسیم',
			'slug' => 'bisim',
			'slug_alt' => 'bisim',
			'status' => 'p'
		], [
			'id' => 65,
			'city_id' => 365,
			'name' => 'پاتریس لومومبا',
			'slug' => 'baqerkhan',
			'slug_alt' => 'patrice-lumumba',
			'status' => 'p'
		], [
			'id' => 66,
			'city_id' => 365,
			'name' => 'پاسداران',
			'slug' => 'pasdaran',
			'slug_alt' => 'pasdaran',
			'status' => 'p'
		], [
			'id' => 67,
			'city_id' => 365,
			'name' => 'پاکدشت',
			'slug' => 'pakdasht',
			'slug_alt' => 'pakdasht',
			'status' => 'p'
		], [
			'id' => 68,
			'city_id' => 365,
			'name' => 'پامنار',
			'slug' => 'pamenar',
			'slug_alt' => 'pamenar',
			'status' => 'p'
		], [
			'id' => 69,
			'city_id' => 365,
			'name' => 'پردیس',
			'slug' => 'pardis',
			'slug_alt' => 'pardis',
			'status' => 'p'
		], [
			'id' => 70,
			'city_id' => 365,
			'name' => 'پرستار',
			'slug' => 'parastar',
			'slug_alt' => 'parastar',
			'status' => 'p'
		], [
			'id' => 71,
			'city_id' => 365,
			'name' => 'پرند',
			'slug' => 'parand',
			'slug_alt' => 'parand',
			'status' => 'p'
		], [
			'id' => 72,
			'city_id' => 365,
			'name' => 'پرواز',
			'slug' => 'parvaz',
			'slug_alt' => 'parvaz',
			'status' => 'p'
		], [
			'id' => 73,
			'city_id' => 365,
			'name' => 'پلیس',
			'slug' => 'tehran-police',
			'slug_alt' => 'tehran-police',
			'status' => 'p'
		], [
			'id' => 74,
			'city_id' => 365,
			'name' => 'پونک',
			'slug' => 'poonak',
			'slug_alt' => 'punak',
			'status' => 'p'
		], [
			'id' => 75,
			'city_id' => 365,
			'name' => 'پیروزی',
			'slug' => 'pirouzi',
			'slug_alt' => 'piroozi',
			'status' => 'p'
		], [
			'id' => 76,
			'city_id' => 365,
			'name' => 'تاکسیرانی',
			'slug' => 'taxirani',
			'slug_alt' => 'taxirani',
			'status' => 'p'
		], [
			'id' => 77,
			'city_id' => 365,
			'name' => 'تجریش',
			'slug' => 'tajrish',
			'slug_alt' => 'tajrish',
			'status' => 'p'
		], [
			'id' => 78,
			'city_id' => 365,
			'name' => 'تسلیحات',
			'slug' => 'taslihat',
			'slug_alt' => 'taslihat',
			'status' => 'p'
		], [
			'id' => 79,
			'city_id' => 365,
			'name' => 'توانیر',
			'slug' => 'tavanir',
			'slug_alt' => 'tavanir',
			'status' => 'p'
		], [
			'id' => 80,
			'city_id' => 365,
			'name' => 'توحید',
			'slug' => 'tohid',
			'slug_alt' => 'towhid',
			'status' => 'p'
		], [
			'id' => 81,
			'city_id' => 365,
			'name' => 'تولید دارو',
			'slug' => 'tolid-daroo',
			'slug_alt' => 'tolid-daroo',
			'status' => 'p'
		], [
			'id' => 82,
			'city_id' => 365,
			'name' => 'تهرانپارس شرقی',
			'slug' => 'east-tehranpars',
			'slug_alt' => 'east-tehran-pars',
			'status' => 'p'
		], [
			'id' => 83,
			'city_id' => 365,
			'name' => 'تهرانپارس غربی',
			'slug' => 'west-tehranpars',
			'slug_alt' => 'west-tehran-pars',
			'status' => 'p'
		], [
			'id' => 84,
			'city_id' => 365,
			'name' => 'تهرانسر',
			'slug' => 'tehransar',
			'slug_alt' => 'tehransar',
			'status' => 'p'
		], [
			'id' => 85,
			'city_id' => 365,
			'name' => 'تهران نو',
			'slug' => 'tehran-no',
			'slug_alt' => 'tehran-now',
			'status' => 'p'
		], [
			'id' => 86,
			'city_id' => 365,
			'name' => 'تهران ویلا',
			'slug' => 'tehranvila',
			'slug_alt' => 'tehran-villa',
			'status' => 'p'
		], [
			'id' => 87,
			'city_id' => 365,
			'name' => 'جابری',
			'slug' => 'jaberi',
			'slug_alt' => 'jaberi',
			'status' => 'p'
		], [
			'id' => 88,
			'city_id' => 365,
			'name' => 'جردن',
			'slug' => 'jordan',
			'slug_alt' => 'jordan',
			'status' => 'p'
		], [
			'id' => 89,
			'city_id' => 365,
			'name' => 'جلفا',
			'slug' => 'tehran-jolfa',
			'slug_alt' => 'tehran-jolfa',
			'status' => 'p'
		], [
			'id' => 90,
			'city_id' => 365,
			'name' => 'جلیلی',
			'slug' => 'jalili',
			'slug_alt' => 'jalili',
			'status' => 'p'
		], [
			'id' => 91,
			'city_id' => 365,
			'name' => 'جماران',
			'slug' => 'jamaran',
			'slug_alt' => 'jamaran',
			'status' => 'p'
		], [
			'id' => 92,
			'city_id' => 365,
			'name' => 'جمال زاده',
			'slug' => 'jamalzadeh',
			'slug_alt' => 'jamalzadeh',
			'status' => 'p'
		], [
			'id' => 93,
			'city_id' => 365,
			'name' => 'جمهوری',
			'slug' => 'jomhouri',
			'slug_alt' => 'jomhouri',
			'status' => 'p'
		], [
			'id' => 94,
			'city_id' => 365,
			'name' => 'جنت آباد جنوبی',
			'slug' => 'south-janat-abad',
			'slug_alt' => 'south-jannat-abad',
			'status' => 'p'
		], [
			'id' => 95,
			'city_id' => 365,
			'name' => 'جنت آباد شمالی',
			'slug' => 'north-janat-abad',
			'slug_alt' => 'north-jannat-abad',
			'status' => 'p'
		], [
			'id' => 96,
			'city_id' => 365,
			'name' => 'جنت آباد مرکزی',
			'slug' => 'central-janat-abad',
			'slug_alt' => 'central-jannat-abad',
			'status' => 'p'
		], [
			'id' => 97,
			'city_id' => 365,
			'name' => 'جوادیه',
			'slug' => 'javadiyeh',
			'slug_alt' => 'javadiyeh',
			'status' => 'p'
		], [
			'id' => 98,
			'city_id' => 365,
			'name' => 'جوادیه تهرانپارس',
			'slug' => 'javadiyeh-tehran-pars',
			'slug_alt' => 'javadiyeh-tehran-pars',
			'status' => 'p'
		], [
			'id' => 99,
			'city_id' => 365,
			'name' => 'جوانمرد قصاب',
			'slug' => 'javanmard-e-ghasab',
			'slug_alt' => 'javanmard-qasab',
			'status' => 'p'
		], [
			'id' => 100,
			'city_id' => 365,
			'name' => 'جهاد',
			'slug' => 'jahad',
			'slug_alt' => 'jahad',
			'status' => 'p'
		], [
			'id' => 101,
			'city_id' => 365,
			'name' => 'جی',
			'slug' => 'jey',
			'slug_alt' => 'jey',
			'status' => 'p'
		], [
			'id' => 102,
			'city_id' => 365,
			'name' => 'جیحون',
			'slug' => 'jeyhoun',
			'slug_alt' => 'jeyhoon',
			'status' => 'p'
		], [
			'id' => 103,
			'city_id' => 365,
			'name' => 'چهارصد دستگاه',
			'slug' => 'charsad-dastgah',
			'slug_alt' => 'chaharsad-dastgah',
			'status' => 'p'
		], [
			'id' => 104,
			'city_id' => 365,
			'name' => 'چیتگر',
			'slug' => 'chitgar',
			'slug_alt' => 'chitgar',
			'status' => 'p'
		], [
			'id' => 105,
			'city_id' => 365,
			'name' => 'چیذر',
			'slug' => 'chizar',
			'slug_alt' => 'chizar',
			'status' => 'p'
		], [
			'id' => 106,
			'city_id' => 365,
			'name' => 'حافظیه',
			'slug' => 'hafezie',
			'slug_alt' => 'hafezie',
			'status' => 'p'
		], [
			'id' => 107,
			'city_id' => 365,
			'name' => 'حسن آباد',
			'slug' => 'hassan-abad',
			'slug_alt' => 'hasan-abad',
			'status' => 'p'
		], [
			'id' => 108,
			'city_id' => 365,
			'name' => 'حسن آباد باقرفر',
			'slug' => 'hasan-abad-baqer-far',
			'slug_alt' => 'hasan-abad-baqerfar',
			'status' => 'p'
		], [
			'id' => 109,
			'city_id' => 365,
			'name' => 'حسین آباد',
			'slug' => 'tehran-hosein-abad',
			'slug_alt' => 'tehran-hosein-abad',
			'status' => 'p'
		], [
			'id' => 110,
			'city_id' => 365,
			'name' => 'حشمتیه',
			'slug' => 'heshamatiyeh',
			'slug_alt' => 'heshmatiyeh',
			'status' => 'p'
		], [
			'id' => 111,
			'city_id' => 365,
			'name' => 'حصار بوعلی',
			'slug' => 'hesar-booali',
			'slug_alt' => 'hesar-booali',
			'status' => 'p'
		], [
			'id' => 112,
			'city_id' => 365,
			'name' => 'حصارک',
			'slug' => 'tehran-hesarak',
			'slug_alt' => 'tehran-hesarak',
			'status' => 'p'
		], [
			'id' => 113,
			'city_id' => 365,
			'name' => 'حکمت',
			'slug' => 'hekmat',
			'slug_alt' => 'hekmat',
			'status' => 'p'
		], [
			'id' => 114,
			'city_id' => 365,
			'name' => 'حکیمیه',
			'slug' => 'hakimiyeh',
			'slug_alt' => 'hakimiyeh',
			'status' => 'p'
		], [
			'id' => 115,
			'city_id' => 365,
			'name' => 'حمزه آباد',
			'slug' => 'hamzeh-abad',
			'slug_alt' => 'hamzeh-abad',
			'status' => 'p'
		], [
			'id' => 116,
			'city_id' => 365,
			'name' => 'خاقانی',
			'slug' => 'tehran-khaghani',
			'slug_alt' => 'tehran-khaghani',
			'status' => 'p'
		], [
			'id' => 117,
			'city_id' => 365,
			'name' => 'خاک سفید',
			'slug' => 'khak-sefid',
			'slug_alt' => 'khak-sefid',
			'status' => 'p'
		], [
			'id' => 118,
			'city_id' => 365,
			'name' => 'خانی آباد',
			'slug' => 'khani-abad',
			'slug_alt' => 'khani-abad',
			'status' => 'p'
		], [
			'id' => 119,
			'city_id' => 365,
			'name' => 'خانی آباد نو',
			'slug' => 'khani-abad-no',
			'slug_alt' => 'khani-abad-no',
			'status' => 'p'
		], [
			'id' => 120,
			'city_id' => 365,
			'name' => 'خاوران',
			'slug' => 'khavaran',
			'slug_alt' => 'khavaran',
			'status' => 'p'
		], [
			'id' => 121,
			'city_id' => 365,
			'name' => 'خزانه',
			'slug' => 'khazaneh',
			'slug_alt' => 'khazaneh',
			'status' => 'p'
		], [
			'id' => 122,
			'city_id' => 365,
			'name' => 'خلیج فارس',
			'slug' => 'khalij-e-fars',
			'slug_alt' => 'khalij-fars',
			'status' => 'p'
		], [
			'id' => 123,
			'city_id' => 365,
			'name' => 'خواجه نصیر طوسی',
			'slug' => 'eshrat-abad',
			'slug_alt' => 'khajeh-nasir-tousi',
			'status' => 'p'
		], [
			'id' => 124,
			'city_id' => 365,
			'name' => 'خواجه نظام الملک',
			'slug' => 'khaje-nezam-molk',
			'slug_alt' => 'khaje-nezam-molk',
			'status' => 'p'
		], [
			'id' => 125,
			'city_id' => 365,
			'name' => 'دارآباد',
			'slug' => 'darabad',
			'slug_alt' => 'dar-abad',
			'status' => 'p'
		], [
			'id' => 126,
			'city_id' => 365,
			'name' => 'دانشگاه تهران',
			'slug' => 'tehran-university',
			'slug_alt' => 'university-of-tehran',
			'status' => 'p'
		], [
			'id' => 127,
			'city_id' => 365,
			'name' => 'دانشگاه شریف',
			'slug' => 'university-of-sharif',
			'slug_alt' => 'university-of-sharif',
			'status' => 'p'
		], [
			'id' => 128,
			'city_id' => 365,
			'name' => 'دانشگاه علم و صنعت',
			'slug' => 'elm-o-sanat',
			'slug_alt' => 'university-of-science-and-technology',
			'status' => 'p'
		], [
			'id' => 129,
			'city_id' => 365,
			'name' => 'دبستان',
			'slug' => 'dabestan',
			'slug_alt' => 'dabestan',
			'status' => 'p'
		], [
			'id' => 130,
			'city_id' => 365,
			'name' => 'درب دوم',
			'slug' => 'darb-dowom',
			'slug_alt' => 'darb-dowom',
			'status' => 'p'
		], [
			'id' => 131,
			'city_id' => 365,
			'name' => 'دربند',
			'slug' => 'darband',
			'slug_alt' => 'darband',
			'status' => 'p'
		], [
			'id' => 132,
			'city_id' => 365,
			'name' => 'دردشت',
			'slug' => 'dardasht',
			'slug_alt' => 'dardasht',
			'status' => 'p'
		], [
			'id' => 133,
			'city_id' => 365,
			'name' => 'درکه',
			'slug' => 'darakeh',
			'slug_alt' => 'darakeh',
			'status' => 'p'
		], [
			'id' => 134,
			'city_id' => 365,
			'name' => 'دروازه شمیران',
			'slug' => 'darvazeh-shemiran',
			'slug_alt' => 'darvazeh-shemiran',
			'status' => 'p'
		], [
			'id' => 135,
			'city_id' => 365,
			'name' => 'دروس',
			'slug' => 'darrous',
			'slug_alt' => 'darrous',
			'status' => 'p'
		], [
			'id' => 136,
			'city_id' => 365,
			'name' => 'دریا',
			'slug' => 'darya',
			'slug_alt' => 'darya',
			'status' => 'p'
		], [
			'id' => 137,
			'city_id' => 365,
			'name' => 'دریاچه شهدای خلیج فارس',
			'slug' => 'chitgar-lake',
			'slug_alt' => 'chitgar-lake',
			'status' => 'p'
		], [
			'id' => 138,
			'city_id' => 365,
			'name' => 'دریان نو',
			'slug' => 'daryan-no',
			'slug_alt' => 'daryan-no',
			'status' => 'p'
		], [
			'id' => 139,
			'city_id' => 365,
			'name' => 'دزاشیب',
			'slug' => 'dezashib',
			'slug_alt' => 'dezashib',
			'status' => 'p'
		], [
			'id' => 140,
			'city_id' => 365,
			'name' => 'دکتر هوشیار',
			'slug' => 'dr-hoshyar',
			'slug_alt' => 'dr-hoshyar',
			'status' => 'p'
		], [
			'id' => 141,
			'city_id' => 365,
			'name' => 'دلگشا',
			'slug' => 'soleymanieh',
			'slug_alt' => 'tehran-delgosha',
			'status' => 'p'
		], [
			'id' => 142,
			'city_id' => 365,
			'name' => 'دولاب',
			'slug' => 'doolab',
			'slug_alt' => 'doolab',
			'status' => 'p'
		], [
			'id' => 143,
			'city_id' => 365,
			'name' => 'دولتخواه',
			'slug' => 'dolatkhah',
			'slug_alt' => 'dolatkhah',
			'status' => 'p'
		], [
			'id' => 144,
			'city_id' => 365,
			'name' => 'دولت آباد',
			'slug' => 'dolat-abad',
			'slug_alt' => 'dolat-abad',
			'status' => 'p'
		], [
			'id' => 145,
			'city_id' => 365,
			'name' => 'دهقان',
			'slug' => 'dehqan',
			'slug_alt' => 'dehqan',
			'status' => 'p'
		], [
			'id' => 146,
			'city_id' => 365,
			'name' => 'دهکده المپیک',
			'slug' => 'dehkade-olympic',
			'slug_alt' => 'dehkadeh-olympic',
			'status' => 'p'
		], [
			'id' => 147,
			'city_id' => 365,
			'name' => 'ده ونک',
			'slug' => 'vanak-village',
			'slug_alt' => 'vanak-village',
			'status' => 'p'
		], [
			'id' => 148,
			'city_id' => 365,
			'name' => 'دیلمان',
			'slug' => 'south-deylaman',
			'slug_alt' => 'deylaman',
			'status' => 'p'
		], [
			'id' => 149,
			'city_id' => 365,
			'name' => 'رباط کریم',
			'slug' => 'robatkarim',
			'slug_alt' => 'robat-karim',
			'status' => 'p'
		], [
			'id' => 150,
			'city_id' => 365,
			'name' => 'رودهن',
			'slug' => 'roodehen',
			'slug_alt' => 'rudehen',
			'status' => 'p'
		], [
			'id' => 151,
			'city_id' => 365,
			'name' => 'زاهد گیلانی',
			'slug' => 'zahed-gilani',
			'slug_alt' => 'zahed-gilani',
			'status' => 'p'
		], [
			'id' => 152,
			'city_id' => 365,
			'name' => 'زرکش',
			'slug' => 'zarkesh',
			'slug_alt' => 'zarkesh',
			'status' => 'p'
		], [
			'id' => 153,
			'city_id' => 365,
			'name' => 'زرگنده',
			'slug' => 'zargandeh',
			'slug_alt' => 'zargandeh',
			'status' => 'p'
		], [
			'id' => 154,
			'city_id' => 365,
			'name' => 'زعفرانیه',
			'slug' => 'zafaraniyeh',
			'slug_alt' => 'zafaraniyeh',
			'status' => 'p'
		], [
			'id' => 155,
			'city_id' => 365,
			'name' => 'زمزم',
			'slug' => 'zamzam',
			'slug_alt' => 'zamzam',
			'status' => 'p'
		], [
			'id' => 156,
			'city_id' => 365,
			'name' => 'زنجان',
			'slug' => 'tehran-zanjan',
			'slug_alt' => 'tehran-zanjan',
			'status' => 'p'
		], [
			'id' => 157,
			'city_id' => 365,
			'name' => 'زهتابی',
			'slug' => 'zehtabi',
			'slug_alt' => 'zehtabi',
			'status' => 'p'
		], [
			'id' => 158,
			'city_id' => 365,
			'name' => 'زیبادشت',
			'slug' => 'shahrak-e-cheshmeh',
			'slug_alt' => 'zibadasht',
			'status' => 'p'
		], [
			'id' => 159,
			'city_id' => 365,
			'name' => 'زینبیه',
			'slug' => 'zeynabeiyeh',
			'slug_alt' => 'zeynabiyeh',
			'status' => 'p'
		], [
			'id' => 160,
			'city_id' => 365,
			'name' => 'سازمان آب',
			'slug' => 'sazman-ab',
			'slug_alt' => 'sazman-aab',
			'status' => 'p'
		], [
			'id' => 161,
			'city_id' => 365,
			'name' => 'سازمان برنامه',
			'slug' => 'sazamn-barnameh',
			'slug_alt' => 'sazman-barnameh',
			'status' => 'p'
		], [
			'id' => 162,
			'city_id' => 365,
			'name' => 'سبلان',
			'slug' => 'sabalan',
			'slug_alt' => 'sabalan',
			'status' => 'p'
		], [
			'id' => 163,
			'city_id' => 365,
			'name' => 'سپهر',
			'slug' => 'sepehr',
			'slug_alt' => 'sepehr',
			'status' => 'p'
		], [
			'id' => 164,
			'city_id' => 365,
			'name' => 'ستارخان',
			'slug' => 'sattarkhan',
			'slug_alt' => 'sattarkhan',
			'status' => 'p'
		], [
			'id' => 165,
			'city_id' => 365,
			'name' => 'سرآسیاب دولاب',
			'slug' => 'sarasiab-doolab',
			'slug_alt' => 'sarasiab-doolab',
			'status' => 'p'
		], [
			'id' => 166,
			'city_id' => 365,
			'name' => 'سرآسیاب مهرآباد',
			'slug' => 'sar-asiyab-mehr-abad',
			'slug_alt' => 'sar-asiyab-mehr-abad',
			'status' => 'p'
		], [
			'id' => 167,
			'city_id' => 365,
			'name' => 'سرتخت',
			'slug' => 'sartakht',
			'slug_alt' => 'sartakht',
			'status' => 'p'
		], [
			'id' => 168,
			'city_id' => 365,
			'name' => 'سرخه حصار',
			'slug' => 'sorkhe-hesar',
			'slug_alt' => 'sorkhe-hesar',
			'status' => 'p'
		], [
			'id' => 169,
			'city_id' => 365,
			'name' => 'سرو آزاد',
			'slug' => 'azad-shahr',
			'slug_alt' => 'sarvazad',
			'status' => 'p'
		], [
			'id' => 170,
			'city_id' => 365,
			'name' => 'سعادت آباد',
			'slug' => 'saadat-abad',
			'slug_alt' => 'saadat-abad',
			'status' => 'p'
		], [
			'id' => 171,
			'city_id' => 365,
			'name' => 'سعیدآباد',
			'slug' => 'saeed-abad',
			'slug_alt' => 'saeed-abad',
			'status' => 'p'
		], [
			'id' => 172,
			'city_id' => 365,
			'name' => 'سلامت',
			'slug' => 'salamat',
			'slug_alt' => 'salamat',
			'status' => 'p'
		], [
			'id' => 173,
			'city_id' => 365,
			'name' => 'سلسبیل',
			'slug' => 'sarsabil',
			'slug_alt' => 'salsabil',
			'status' => 'p'
		], [
			'id' => 174,
			'city_id' => 365,
			'name' => 'سلیمانی',
			'slug' => 'soleymani',
			'slug_alt' => 'soleymani',
			'status' => 'p'
		], [
			'id' => 175,
			'city_id' => 365,
			'name' => 'سنایی',
			'slug' => 'motahari',
			'slug_alt' => 'sanaey',
			'status' => 'p'
		], [
			'id' => 176,
			'city_id' => 365,
			'name' => 'سنگلج',
			'slug' => 'sanglaj',
			'slug_alt' => 'sangelaj',
			'status' => 'p'
		], [
			'id' => 177,
			'city_id' => 365,
			'name' => 'سوهانک',
			'slug' => 'sohanak',
			'slug_alt' => 'sohanak',
			'status' => 'p'
		], [
			'id' => 178,
			'city_id' => 365,
			'name' => 'سهروردی',
			'slug' => 'north-sohrevardi',
			'slug_alt' => 'sohrevardi',
			'status' => 'p'
		], [
			'id' => 179,
			'city_id' => 365,
			'name' => 'سیدخندان',
			'slug' => 'seyed-khandan',
			'slug_alt' => 'seyyed-khandan',
			'status' => 'p'
		], [
			'id' => 180,
			'city_id' => 365,
			'name' => 'سیروس',
			'slug' => 'sirous',
			'slug_alt' => 'sirous',
			'status' => 'p'
		], [
			'id' => 181,
			'city_id' => 365,
			'name' => 'سیزده آبان',
			'slug' => 'sizdah-aban',
			'slug_alt' => 'sizdah-aban',
			'status' => 'p'
		], [
			'id' => 182,
			'city_id' => 365,
			'name' => 'شادآباد',
			'slug' => 'shadabad',
			'slug_alt' => 'shad-abad',
			'status' => 'p'
		], [
			'id' => 183,
			'city_id' => 365,
			'name' => 'شادمهر',
			'slug' => 'shadman',
			'slug_alt' => 'shademan',
			'status' => 'p'
		], [
			'id' => 184,
			'city_id' => 365,
			'name' => 'شارق شرقی',
			'slug' => 'east-shareq',
			'slug_alt' => 'east-shareq',
			'status' => 'p'
		], [
			'id' => 185,
			'city_id' => 365,
			'name' => 'شاندیز',
			'slug' => 'tehran-shandiz',
			'slug_alt' => 'tehran-shandiz',
			'status' => 'p'
		], [
			'id' => 186,
			'city_id' => 365,
			'name' => 'شاهد',
			'slug' => 'shahed',
			'slug_alt' => 'shahed',
			'status' => 'p'
		], [
			'id' => 187,
			'city_id' => 365,
			'name' => 'شاهین',
			'slug' => 'shahin',
			'slug_alt' => 'shahin',
			'status' => 'p'
		], [
			'id' => 188,
			'city_id' => 365,
			'name' => 'شبیری',
			'slug' => 'shabiri',
			'slug_alt' => 'shabiri',
			'status' => 'p'
		], [
			'id' => 189,
			'city_id' => 365,
			'name' => 'شریف',
			'slug' => 'sharif',
			'slug_alt' => 'sharif',
			'status' => 'p'
		], [
			'id' => 190,
			'city_id' => 365,
			'name' => 'شریف آباد',
			'slug' => 'sharifabad',
			'slug_alt' => 'sharifabad',
			'status' => 'p'
		], [
			'id' => 191,
			'city_id' => 365,
			'name' => 'شکوفه',
			'slug' => 'shokoofeh',
			'slug_alt' => 'shokoofeh',
			'status' => 'p'
		], [
			'id' => 192,
			'city_id' => 365,
			'name' => 'شمس آباد',
			'slug' => 'shams-abad',
			'slug_alt' => 'shams-abad',
			'status' => 'p'
		], [
			'id' => 193,
			'city_id' => 365,
			'name' => 'شمشیری',
			'slug' => 'shamshiri',
			'slug_alt' => 'shamshiri',
			'status' => 'p'
		], [
			'id' => 194,
			'city_id' => 365,
			'name' => 'شمیران نو',
			'slug' => 'shemiran-no',
			'slug_alt' => 'shemiran-now',
			'status' => 'p'
		], [
			'id' => 195,
			'city_id' => 365,
			'name' => 'شوش',
			'slug' => 'shoosh',
			'slug_alt' => 'shoosh',
			'status' => 'p'
		], [
			'id' => 196,
			'city_id' => 365,
			'name' => 'شهادت',
			'slug' => 'shahadat',
			'slug_alt' => 'shahadat',
			'status' => 'p'
		], [
			'id' => 197,
			'city_id' => 365,
			'name' => 'شهرآرا',
			'slug' => 'sharara',
			'slug_alt' => 'shahrara',
			'status' => 'p'
		], [
			'id' => 198,
			'city_id' => 365,
			'name' => 'شهران جنوبی',
			'slug' => 'south-shahran',
			'slug_alt' => 'south-shahran',
			'status' => 'p'
		], [
			'id' => 199,
			'city_id' => 365,
			'name' => 'شهران شمالی',
			'slug' => 'north-shahran',
			'slug_alt' => 'north-shahran',
			'status' => 'p'
		], [
			'id' => 200,
			'city_id' => 365,
			'name' => 'شهر ری - استخر',
			'slug' => 'estakhr-rey',
			'slug_alt' => 'estakhr-rey',
			'status' => 'p'
		], [
			'id' => 201,
			'city_id' => 365,
			'name' => 'شهر ری - اقدسیه',
			'slug' => 'aqdasiyeh-rey',
			'slug_alt' => 'aqdasiyeh-rey',
			'status' => 'p'
		], [
			'id' => 202,
			'city_id' => 365,
			'name' => 'شهر ری - تقی آباد',
			'slug' => 'taqiabad-rey',
			'slug_alt' => 'taqiabad-rey',
			'status' => 'p'
		], [
			'id' => 203,
			'city_id' => 365,
			'name' => 'شهر ری - شهرک شهید مفتح',
			'slug' => 'shahrak-e-shahid-mofateh',
			'slug_alt' => 'shahrak-shahid-mofatteh',
			'status' => 'p'
		], [
			'id' => 204,
			'city_id' => 365,
			'name' => 'شهر ری - عباس آباد',
			'slug' => 'abbas-abad-rey',
			'slug_alt' => 'abbas-abad-rey',
			'status' => 'p'
		], [
			'id' => 205,
			'city_id' => 365,
			'name' => 'شهر ری - علائین',
			'slug' => 'shahrak-e-rezvan',
			'slug_alt' => 'alain-rey',
			'status' => 'p'
		], [
			'id' => 206,
			'city_id' => 365,
			'name' => 'شهر ری - هاشم آباد',
			'slug' => 'shahr-e-rey',
			'slug_alt' => 'hashem-abad-rey',
			'status' => 'p'
		], [
			'id' => 207,
			'city_id' => 365,
			'name' => 'شهر زیبا',
			'slug' => 'shahr-e-ziba',
			'slug_alt' => 'shahr-ziba',
			'status' => 'p'
		], [
			'id' => 208,
			'city_id' => 365,
			'name' => 'شهر قدس',
			'slug' => 'shahr-e-qods',
			'slug_alt' => 'qods',
			'status' => 'p'
		], [
			'id' => 209,
			'city_id' => 365,
			'name' => 'شهرک آپادانا',
			'slug' => 'shahrak-e-apadana',
			'slug_alt' => 'shahrak-apadana',
			'status' => 'p'
		], [
			'id' => 210,
			'city_id' => 365,
			'name' => 'شهرک آزادی',
			'slug' => 'shahrak-e-azadi',
			'slug_alt' => 'azadi',
			'status' => 'p'
		], [
			'id' => 211,
			'city_id' => 365,
			'name' => 'شهرک آسمان',
			'slug' => 'shahrak-e-aseman',
			'slug_alt' => 'shahrak-aseman',
			'status' => 'p'
		], [
			'id' => 212,
			'city_id' => 365,
			'name' => 'شهرک ابوذر',
			'slug' => 'shahrak-e-aboozar',
			'slug_alt' => 'shahrak-aboozar',
			'status' => 'p'
		], [
			'id' => 213,
			'city_id' => 365,
			'name' => 'شهرک استقلال',
			'slug' => 'shaharak-e-esteqlal',
			'slug_alt' => 'shahrak-esteqlal',
			'status' => 'p'
		], [
			'id' => 214,
			'city_id' => 365,
			'name' => 'شهرک امام خمینی',
			'slug' => 'shahrak-e-emamkhomeyni',
			'slug_alt' => 'shahrak-arghavan-emam-khomeyni',
			'status' => 'p'
		], [
			'id' => 215,
			'city_id' => 365,
			'name' => 'شهرک امید',
			'slug' => 'shahrak-e-omid',
			'slug_alt' => 'shahrak-omid',
			'status' => 'p'
		], [
			'id' => 216,
			'city_id' => 365,
			'name' => 'شهرک امیرالمومنین',
			'slug' => 'shahrak-e-amiralmomenin',
			'slug_alt' => 'shahrak-amiralmomenin',
			'status' => 'p'
		], [
			'id' => 217,
			'city_id' => 365,
			'name' => 'شهرک انصار',
			'slug' => 'shahrak-e-ansar',
			'slug_alt' => 'shahrak-ansar',
			'status' => 'p'
		], [
			'id' => 218,
			'city_id' => 365,
			'name' => 'شهرک پاسداران',
			'slug' => 'shahrak-pasdaran',
			'slug_alt' => 'shahrak-pasdaran',
			'status' => 'p'
		], [
			'id' => 219,
			'city_id' => 365,
			'name' => 'شهرک پرواز',
			'slug' => 'shahrak-e-parvaz',
			'slug_alt' => 'shahrak-parvaz',
			'status' => 'p'
		], [
			'id' => 220,
			'city_id' => 365,
			'name' => 'شهرک تختی',
			'slug' => 'shahrak-e-takhti',
			'slug_alt' => 'shahrak-takhti',
			'status' => 'p'
		], [
			'id' => 221,
			'city_id' => 365,
			'name' => 'شهرک دانشگاه تهران',
			'slug' => 'shahrak-daneshgah-tehran',
			'slug_alt' => 'shahrak-daneshgah-tehran',
			'status' => 'p'
		], [
			'id' => 222,
			'city_id' => 365,
			'name' => 'شهرک دانشگاهی',
			'slug' => 'shahrak-daneshgahi',
			'slug_alt' => 'shahrak-daneshgahi',
			'status' => 'p'
		], [
			'id' => 223,
			'city_id' => 365,
			'name' => 'شهرک دریا',
			'slug' => 'shahrak-e-darya',
			'slug_alt' => 'shahrak-darya',
			'status' => 'p'
		], [
			'id' => 224,
			'city_id' => 365,
			'name' => 'شهرک راه آهن',
			'slug' => 'west-shahrak-e-golestan',
			'slug_alt' => 'shahrak-rahahan',
			'status' => 'p'
		], [
			'id' => 225,
			'city_id' => 365,
			'name' => 'شهرک ژاندارمری',
			'slug' => 'shahrak-e-jandarmeri',
			'slug_alt' => 'shahrak-jandarmeri',
			'status' => 'p'
		], [
			'id' => 226,
			'city_id' => 365,
			'name' => 'شهرک سینمایی',
			'slug' => 'shahrak-e-vilashahr',
			'slug_alt' => 'shahrak-ghazali-cinema',
			'status' => 'p'
		], [
			'id' => 227,
			'city_id' => 365,
			'name' => 'شهرک شریعتی',
			'slug' => 'shaharak-e-shariyati',
			'slug_alt' => 'shahrak-shariati',
			'status' => 'p'
		], [
			'id' => 228,
			'city_id' => 365,
			'name' => 'شهرک شریفی',
			'slug' => 'shaharak-e-sharifi',
			'slug_alt' => 'shahrak-sharifi',
			'status' => 'p'
		], [
			'id' => 229,
			'city_id' => 365,
			'name' => 'شهرک شهید باقری',
			'slug' => 'shahrak-shahid-bagheri',
			'slug_alt' => 'shahrak-shahid-bagheri',
			'status' => 'p'
		], [
			'id' => 230,
			'city_id' => 365,
			'name' => 'شهرک صدرا',
			'slug' => 'azadi-sport-complex',
			'slug_alt' => 'shahrak-sadra',
			'status' => 'p'
		], [
			'id' => 231,
			'city_id' => 365,
			'name' => 'شهرک طالقانی',
			'slug' => 'shahrak-e-taleghani',
			'slug_alt' => 'shahrak-taleqani',
			'status' => 'p'
		], [
			'id' => 232,
			'city_id' => 365,
			'name' => 'شهرک غرب',
			'slug' => 'shahrak-e-gharb',
			'slug_alt' => 'shahrak-gharb',
			'status' => 'p'
		], [
			'id' => 233,
			'city_id' => 365,
			'name' => 'شهرک غزالی',
			'slug' => 'shahrak-e-ghazali',
			'slug_alt' => 'shahrak-ghazali',
			'status' => 'p'
		], [
			'id' => 234,
			'city_id' => 365,
			'name' => 'شهرک فردوس',
			'slug' => 'shahrak-e-ferdows',
			'slug_alt' => 'shahrak-ferdos',
			'status' => 'p'
		], [
			'id' => 235,
			'city_id' => 365,
			'name' => 'شهرک فرهنگیان',
			'slug' => 'shahrak-farhangian',
			'slug_alt' => 'shahrak-farhangian',
			'status' => 'p'
		], [
			'id' => 236,
			'city_id' => 365,
			'name' => 'شهرک کوهسار',
			'slug' => 'shahrak-e-koohsar',
			'slug_alt' => 'shahrak-koohsar',
			'status' => 'p'
		], [
			'id' => 237,
			'city_id' => 365,
			'name' => 'شهرک کیانشهر',
			'slug' => 'shahrak-e-kianshahr',
			'slug_alt' => 'shahrak-kyanshahr',
			'status' => 'p'
		], [
			'id' => 238,
			'city_id' => 365,
			'name' => 'شهرک گلها',
			'slug' => 'shahrak-golha',
			'slug_alt' => 'shahrak-golha',
			'status' => 'p'
		], [
			'id' => 239,
			'city_id' => 365,
			'name' => 'شهرک محلاتی',
			'slug' => 'shahrak-e-mahalati',
			'slug_alt' => 'shahrak-mahallati',
			'status' => 'p'
		], [
			'id' => 240,
			'city_id' => 365,
			'name' => 'شهرک مسلمین',
			'slug' => 'shaharak-e-moslemin',
			'slug_alt' => 'shahrak-moslemin',
			'status' => 'p'
		], [
			'id' => 241,
			'city_id' => 365,
		'name' => 'شهرک نفت (منطقه ۱)',
			'slug' => 'shahrak-naft',
			'slug_alt' => 'shahrak-naft',
			'status' => 'p'
		], [
			'id' => 242,
			'city_id' => 365,
		'name' => 'شهرک نفت (منطقه ۵)',
			'slug' => 'shahrak-naft-district5',
			'slug_alt' => 'shahrak-naft-district5',
			'status' => 'p'
		], [
			'id' => 243,
			'city_id' => 365,
		'name' => 'شهرک والفجر (منطقه ۶)',
			'slug' => 'shahrak-valfajr',
			'slug_alt' => 'shahrak-valfajr',
			'status' => 'p'
		], [
			'id' => 244,
			'city_id' => 365,
			'name' => 'شهرک ولیعصر',
			'slug' => 'shahrak-e-vali-e-asr',
			'slug_alt' => 'shahrak-vali-asr',
			'status' => 'p'
		], [
			'id' => 245,
			'city_id' => 365,
			'name' => 'شهریار',
			'slug' => 'shahriar',
			'slug_alt' => 'shahriar',
			'status' => 'p'
		], [
			'id' => 246,
			'city_id' => 365,
			'name' => 'شهید آوینی',
			'slug' => 'shahid-avini',
			'slug_alt' => 'shahid-avini',
			'status' => 'p'
		], [
			'id' => 247,
			'city_id' => 365,
			'name' => 'شهید اسدی',
			'slug' => 'shahid-asadi',
			'slug_alt' => 'shahid-asadi',
			'status' => 'p'
		], [
			'id' => 248,
			'city_id' => 365,
			'name' => 'شهید بروجردی',
			'slug' => 'shahid-borujerdi',
			'slug_alt' => 'shahid-borujerdi',
			'status' => 'p'
		], [
			'id' => 249,
			'city_id' => 365,
			'name' => 'شهید دستغیب',
			'slug' => 'shahid-dastgheyb',
			'slug_alt' => 'shahid-dastgheyb',
			'status' => 'p'
		], [
			'id' => 250,
			'city_id' => 365,
			'name' => 'شهید رجایی',
			'slug' => 'eslam-abad',
			'slug_alt' => 'shahid-rajaie',
			'status' => 'p'
		], [
			'id' => 251,
			'city_id' => 365,
			'name' => 'شیان',
			'slug' => 'shian',
			'slug_alt' => 'shian',
			'status' => 'p'
		], [
			'id' => 252,
			'city_id' => 365,
			'name' => 'شیخ هادی',
			'slug' => 'sheykh-hadi',
			'slug_alt' => 'sheykh-hadi',
			'status' => 'p'
		], [
			'id' => 253,
			'city_id' => 365,
			'name' => 'شیرازی',
			'slug' => 'shirazi',
			'slug_alt' => 'shirazi',
			'status' => 'p'
		], [
			'id' => 254,
			'city_id' => 365,
			'name' => 'شیوا',
			'slug' => 'shiva',
			'slug_alt' => 'shiva',
			'status' => 'p'
		], [
			'id' => 255,
			'city_id' => 365,
			'name' => 'صاحب الزمان',
			'slug' => 'saheb-al-zaman',
			'slug_alt' => 'saheb-al-zaman',
			'status' => 'p'
		], [
			'id' => 256,
			'city_id' => 365,
			'name' => 'صادقیه',
			'slug' => 'sadeghiyeh',
			'slug_alt' => 'sadeghiyeh',
			'status' => 'p'
		], [
			'id' => 257,
			'city_id' => 365,
			'name' => 'صالح آباد شرقی',
			'slug' => 'east-saleh-abad',
			'slug_alt' => 'east-saleh-abad',
			'status' => 'p'
		], [
			'id' => 258,
			'city_id' => 365,
			'name' => 'صد دستگاه',
			'slug' => 'sad-dastgah',
			'slug_alt' => 'sad-dastgah',
			'status' => 'p'
		], [
			'id' => 259,
			'city_id' => 365,
			'name' => 'صفا',
			'slug' => 'sheykh-al-raeis',
			'slug_alt' => 'safa',
			'status' => 'p'
		], [
			'id' => 260,
			'city_id' => 365,
		'name' => 'صفائیه (چشمه علی)',
			'slug' => 'safaiye',
			'slug_alt' => 'safaiye',
			'status' => 'p'
		], [
			'id' => 261,
			'city_id' => 365,
			'name' => 'طرشت',
			'slug' => 'tarasht',
			'slug_alt' => 'tarasht',
			'status' => 'p'
		], [
			'id' => 262,
			'city_id' => 365,
			'name' => 'طوس',
			'slug' => 'tous',
			'slug_alt' => 'tous',
			'status' => 'p'
		], [
			'id' => 263,
			'city_id' => 365,
			'name' => 'طیب',
			'slug' => 'tayeb',
			'slug_alt' => 'tayeb',
			'status' => 'p'
		], [
			'id' => 264,
			'city_id' => 365,
			'name' => 'ظفر',
			'slug' => 'zafar',
			'slug_alt' => 'zafar',
			'status' => 'p'
		], [
			'id' => 265,
			'city_id' => 365,
			'name' => 'ظهیرآباد',
			'slug' => 'zahir-abad',
			'slug_alt' => 'zahir-abad',
			'status' => 'p'
		], [
			'id' => 266,
			'city_id' => 365,
			'name' => 'عارف',
			'slug' => 'aref',
			'slug_alt' => 'aref',
			'status' => 'p'
		], [
			'id' => 267,
			'city_id' => 365,
			'name' => 'عباس آباد',
			'slug' => 'abbas-abad',
			'slug_alt' => 'abbas-abad',
			'status' => 'p'
		], [
			'id' => 268,
			'city_id' => 365,
			'name' => 'عبدالله آباد',
			'slug' => 'abdollah-abad',
			'slug_alt' => 'abdollah-abad',
			'status' => 'p'
		], [
			'id' => 269,
			'city_id' => 365,
			'name' => 'عبدل آباد',
			'slug' => 'abdol-abad',
			'slug_alt' => 'abdol-abad',
			'status' => 'p'
		], [
			'id' => 270,
			'city_id' => 365,
			'name' => 'علی آباد',
			'slug' => 'south-ali-abad',
			'slug_alt' => 'ali-abad',
			'status' => 'p'
		], [
			'id' => 271,
			'city_id' => 365,
			'name' => 'فاطمی',
			'slug' => 'north-karegar',
			'slug_alt' => 'fatemi',
			'status' => 'p'
		], [
			'id' => 272,
			'city_id' => 365,
			'name' => 'فتح',
			'slug' => 'fath',
			'slug_alt' => 'fath',
			'status' => 'p'
		], [
			'id' => 273,
			'city_id' => 365,
			'name' => 'فدک',
			'slug' => 'fadak',
			'slug_alt' => 'fadak',
			'status' => 'p'
		], [
			'id' => 274,
			'city_id' => 365,
			'name' => 'فرحزاد',
			'slug' => 'farahzad',
			'slug_alt' => 'farahzad',
			'status' => 'p'
		], [
			'id' => 275,
			'city_id' => 365,
			'name' => 'فردوسی',
			'slug' => 'ferdowsi',
			'slug_alt' => 'ferdowsi',
			'status' => 'p'
		], [
			'id' => 276,
			'city_id' => 365,
			'name' => 'فرمانیه',
			'slug' => 'farmaniyeh',
			'slug_alt' => 'farmanieh',
			'status' => 'p'
		], [
			'id' => 277,
			'city_id' => 365,
			'name' => 'فرودگاه مهرآباد',
			'slug' => 'mehrabad-airport',
			'slug_alt' => 'mehrabad-international-airport',
			'status' => 'p'
		], [
			'id' => 278,
			'city_id' => 365,
			'name' => 'فشم',
			'slug' => 'fasham',
			'slug_alt' => 'fasham',
			'status' => 'p'
		], [
			'id' => 279,
			'city_id' => 365,
			'name' => 'فلاح',
			'slug' => 'fallah',
			'slug_alt' => 'falah',
			'status' => 'p'
		], [
			'id' => 280,
			'city_id' => 365,
			'name' => 'فیروزآبادی',
			'slug' => 'firoozabadi',
			'slug_alt' => 'firoozabadi',
			'status' => 'p'
		], [
			'id' => 281,
			'city_id' => 365,
			'name' => 'فیروزکوه',
			'slug' => 'firuzkuh',
			'slug_alt' => 'firuzkuh',
			'status' => 'p'
		], [
			'id' => 282,
			'city_id' => 365,
			'name' => 'قاسم آباد',
			'slug' => 'qasemabad',
			'slug_alt' => 'qasemabad',
			'status' => 'p'
		], [
			'id' => 283,
			'city_id' => 365,
			'name' => 'قبا',
			'slug' => 'qoba',
			'slug_alt' => 'qoba',
			'status' => 'p'
		], [
			'id' => 284,
			'city_id' => 365,
			'name' => 'قرچک',
			'slug' => 'qarchak',
			'slug_alt' => 'qarchak',
			'status' => 'p'
		], [
			'id' => 285,
			'city_id' => 365,
			'name' => 'قزل قلعه',
			'slug' => 'qezel-qaleh',
			'slug_alt' => 'qezel-qaleh',
			'status' => 'p'
		], [
			'id' => 286,
			'city_id' => 365,
			'name' => 'قصر فیروزه ۱',
			'slug' => 'qasr-e-firoozeh-yek',
			'slug_alt' => 'qasr-firuzeh-yek',
			'status' => 'p'
		], [
			'id' => 287,
			'city_id' => 365,
			'name' => 'قصر فیروزه ۲',
			'slug' => 'qasr-e-firooze-do',
			'slug_alt' => 'qasr-firuzeh-do',
			'status' => 'p'
		], [
			'id' => 288,
			'city_id' => 365,
			'name' => 'قلمستان',
			'slug' => 'qalamestan',
			'slug_alt' => 'qalamestan',
			'status' => 'p'
		], [
			'id' => 289,
			'city_id' => 365,
			'name' => 'قلهک',
			'slug' => 'gholhak',
			'slug_alt' => 'qolhak',
			'status' => 'p'
		], [
			'id' => 290,
			'city_id' => 365,
			'name' => 'قنات کوثر',
			'slug' => 'ghanat-kosar',
			'slug_alt' => 'ghanat-kowsar',
			'status' => 'p'
		], [
			'id' => 291,
			'city_id' => 365,
			'name' => 'قیام',
			'slug' => 'qiam',
			'slug_alt' => 'qiam',
			'status' => 'p'
		], [
			'id' => 292,
			'city_id' => 365,
			'name' => 'قیام دشت',
			'slug' => 'qiamdash',
			'slug_alt' => 'qiamdasht',
			'status' => 'p'
		], [
			'id' => 293,
			'city_id' => 365,
			'name' => 'قیطریه',
			'slug' => 'qeytariyeh',
			'slug_alt' => 'qeytarieh',
			'status' => 'p'
		], [
			'id' => 294,
			'city_id' => 365,
			'name' => 'کاروان',
			'slug' => 'karevan',
			'slug_alt' => 'karevan',
			'status' => 'p'
		], [
			'id' => 295,
			'city_id' => 365,
			'name' => 'کاشانک',
			'slug' => 'kashanak',
			'slug_alt' => 'kashanak',
			'status' => 'p'
		], [
			'id' => 296,
			'city_id' => 365,
			'name' => 'کاظم آباد',
			'slug' => 'kazem-abad',
			'slug_alt' => 'kazem-abad',
			'status' => 'p'
		], [
			'id' => 297,
			'city_id' => 365,
			'name' => 'کامرانیه',
			'slug' => 'kamraniyeh',
			'slug_alt' => 'kamraniyeh',
			'status' => 'p'
		], [
			'id' => 298,
			'city_id' => 365,
			'name' => 'کرمان',
			'slug' => 'tehran-kerman',
			'slug_alt' => 'tehran-kerman',
			'status' => 'p'
		], [
			'id' => 299,
			'city_id' => 365,
			'name' => 'کریم آباد',
			'slug' => 'karim-abad',
			'slug_alt' => 'karim-abad',
			'status' => 'p'
		], [
			'id' => 300,
			'city_id' => 365,
			'name' => 'کن',
			'slug' => 'kan',
			'slug_alt' => 'kan',
			'status' => 'p'
		], [
			'id' => 301,
			'city_id' => 365,
			'name' => 'کوثر',
			'slug' => 'kosar',
			'slug_alt' => 'kosar',
			'status' => 'p'
		], [
			'id' => 302,
			'city_id' => 365,
			'name' => 'کوهک',
			'slug' => 'kuhak',
			'slug_alt' => 'kouhak',
			'status' => 'p'
		], [
			'id' => 303,
			'city_id' => 365,
			'name' => 'کوی بیمه',
			'slug' => 'kooy-e-bimeh',
			'slug_alt' => 'kuy-bimeh',
			'status' => 'p'
		], [
			'id' => 304,
			'city_id' => 365,
			'name' => 'کوی فراز',
			'slug' => 'kuy-faraz',
			'slug_alt' => 'kuy-faraz',
			'status' => 'p'
		], [
			'id' => 305,
			'city_id' => 365,
			'name' => 'کوی فردوس',
			'slug' => 'kooy-e-ferdos',
			'slug_alt' => 'kuy-ferdows',
			'status' => 'p'
		], [
			'id' => 306,
			'city_id' => 365,
			'name' => 'کوی مهران',
			'slug' => 'hasan-abad-shomali',
			'slug_alt' => 'kuy-mehran',
			'status' => 'p'
		], [
			'id' => 307,
			'city_id' => 365,
			'name' => 'کوی نوبنیاد',
			'slug' => 'kuy-nobonyad',
			'slug_alt' => 'kuy-nobonyad',
			'status' => 'p'
		], [
			'id' => 308,
			'city_id' => 365,
			'name' => 'کوی هفدهم شهریور',
			'slug' => 'kooye-e-hefdahom-e-shahrivar',
			'slug_alt' => 'kuy-17-shahrivar',
			'status' => 'p'
		], [
			'id' => 309,
			'city_id' => 365,
			'name' => 'گاندی',
			'slug' => 'gandi',
			'slug_alt' => 'gandhi',
			'status' => 'p'
		], [
			'id' => 310,
			'city_id' => 365,
			'name' => 'گرگان',
			'slug' => 'tehran-gorgan',
			'slug_alt' => 'tehran-gorgan',
			'status' => 'p'
		], [
			'id' => 311,
			'city_id' => 365,
			'name' => 'گلاب دره',
			'slug' => 'golab-dareh',
			'slug_alt' => 'golab-darreh',
			'status' => 'p'
		], [
			'id' => 312,
			'city_id' => 365,
			'name' => 'گلچین',
			'slug' => 'golchin',
			'slug_alt' => 'golchin',
			'status' => 'p'
		], [
			'id' => 313,
			'city_id' => 365,
			'name' => 'گمرک',
			'slug' => 'gomrok',
			'slug_alt' => 'gomrok',
			'status' => 'p'
		], [
			'id' => 314,
			'city_id' => 365,
		'name' => 'گیشا (کوی نصر)',
			'slug' => 'gisha',
			'slug_alt' => 'gisha',
			'status' => 'p'
		], [
			'id' => 315,
			'city_id' => 365,
			'name' => 'لشکر',
			'slug' => 'tehran-lashkar',
			'slug_alt' => 'tehran-lashkar',
			'status' => 'p'
		], [
			'id' => 316,
			'city_id' => 365,
			'name' => 'لواسان',
			'slug' => 'lavasan',
			'slug_alt' => 'lavasan',
			'status' => 'p'
		], [
			'id' => 317,
			'city_id' => 365,
			'name' => 'لویزان',
			'slug' => 'lavizan',
			'slug_alt' => 'lavizan',
			'status' => 'p'
		], [
			'id' => 318,
			'city_id' => 365,
			'name' => 'مبارک آباد بهشتی',
			'slug' => 'mobarak-abad-e-beheshti',
			'slug_alt' => 'mobarak-abad-beheshti',
			'status' => 'p'
		], [
			'id' => 319,
			'city_id' => 365,
			'name' => 'مجیدآباد',
			'slug' => 'majid-abad',
			'slug_alt' => 'majid-abad',
			'status' => 'p'
		], [
			'id' => 320,
			'city_id' => 365,
			'name' => 'مجیدیه',
			'slug' => 'majidiyeh',
			'slug_alt' => 'majidiyeh',
			'status' => 'p'
		], [
			'id' => 321,
			'city_id' => 365,
			'name' => 'محمودیه',
			'slug' => 'mahmoodiyeh',
			'slug_alt' => 'mahmoodiyeh',
			'status' => 'p'
		], [
			'id' => 322,
			'city_id' => 365,
			'name' => 'مخصوص',
			'slug' => 'makhsous',
			'slug_alt' => 'makhsous',
			'status' => 'p'
		], [
			'id' => 323,
			'city_id' => 365,
			'name' => 'مدائن',
			'slug' => 'sarsabz',
			'slug_alt' => 'madaen',
			'status' => 'p'
		], [
			'id' => 324,
			'city_id' => 365,
			'name' => 'مرادآباد',
			'slug' => 'morad-abad',
			'slug_alt' => 'morad-abad',
			'status' => 'p'
		], [
			'id' => 325,
			'city_id' => 365,
			'name' => 'مرزداران',
			'slug' => 'marzdaran',
			'slug_alt' => 'marzdaran',
			'status' => 'p'
		], [
			'id' => 326,
			'city_id' => 365,
			'name' => 'مسعودیه',
			'slug' => 'masoudieh',
			'slug_alt' => 'masoodieh',
			'status' => 'p'
		], [
			'id' => 327,
			'city_id' => 365,
			'name' => 'مسگرآباد',
			'slug' => 'mesgar-abad',
			'slug_alt' => 'mesgar-abad',
			'status' => 'p'
		], [
			'id' => 328,
			'city_id' => 365,
			'name' => 'مشیریه',
			'slug' => 'moshiriyeh',
			'slug_alt' => 'moshiriyeh',
			'status' => 'p'
		], [
			'id' => 329,
			'city_id' => 365,
			'name' => 'مقدم',
			'slug' => 'moqadam',
			'slug_alt' => 'moqadam',
			'status' => 'p'
		], [
			'id' => 330,
			'city_id' => 365,
			'name' => 'ملک آباد',
			'slug' => 'malek-abad',
			'slug_alt' => 'malekabad',
			'status' => 'p'
		], [
			'id' => 331,
			'city_id' => 365,
		'name' => 'منصوریه (پل سیمان)',
			'slug' => 'mansouriyeh',
			'slug_alt' => 'mansuriyeh',
			'status' => 'p'
		], [
			'id' => 332,
			'city_id' => 365,
			'name' => 'منیریه',
			'slug' => 'moniriyeh',
			'slug_alt' => 'moniriyeh',
			'status' => 'p'
		], [
			'id' => 333,
			'city_id' => 365,
			'name' => 'مولوی',
			'slug' => 'molavi',
			'slug_alt' => 'rumi',
			'status' => 'p'
		], [
			'id' => 334,
			'city_id' => 365,
			'name' => 'مهرآباد جنوبی',
			'slug' => 'south-mehrabad',
			'slug_alt' => 'south-mehr-abad',
			'status' => 'p'
		], [
			'id' => 335,
			'city_id' => 365,
			'name' => 'میدان انقلاب',
			'slug' => 'enqelab',
			'slug_alt' => 'meydan-enghelab',
			'status' => 'p'
		], [
			'id' => 336,
			'city_id' => 365,
			'name' => 'میدان حر',
			'slug' => 'hor-square',
			'slug_alt' => 'meydan-horr',
			'status' => 'p'
		], [
			'id' => 337,
			'city_id' => 365,
			'name' => 'میدان ولیعصر',
			'slug' => 'valiasr',
			'slug_alt' => 'meydan-valiasr',
			'status' => 'p'
		], [
			'id' => 338,
			'city_id' => 365,
			'name' => 'میرداماد',
			'slug' => 'mirdamad',
			'slug_alt' => 'mirdamad',
			'status' => 'p'
		], [
			'id' => 339,
			'city_id' => 365,
			'name' => 'مینا',
			'slug' => 'mina',
			'slug_alt' => 'mina',
			'status' => 'p'
		], [
			'id' => 340,
			'city_id' => 365,
			'name' => 'مینابی',
			'slug' => 'minabi',
			'slug_alt' => 'minabi',
			'status' => 'p'
		], [
			'id' => 341,
			'city_id' => 365,
			'name' => 'نارمک',
			'slug' => 'narmak',
			'slug_alt' => 'narmak',
			'status' => 'p'
		], [
			'id' => 342,
			'city_id' => 365,
			'name' => 'نارمک جنوبی',
			'slug' => 'south-narmak',
			'slug_alt' => 'south-narmak',
			'status' => 'p'
		], [
			'id' => 343,
			'city_id' => 365,
			'name' => 'نازی آباد',
			'slug' => 'nazi-abad',
			'slug_alt' => 'nazi-abad',
			'status' => 'p'
		], [
			'id' => 344,
			'city_id' => 365,
		'name' => 'نبی اکرم(ص)',
			'slug' => 'nabi-akram',
			'slug_alt' => 'nabi-akram',
			'status' => 'p'
		], [
			'id' => 345,
			'city_id' => 365,
			'name' => 'نجات اللهی',
			'slug' => 'nejatollahi',
			'slug_alt' => 'nejatollahi',
			'status' => 'p'
		], [
			'id' => 346,
			'city_id' => 365,
			'name' => 'نصرت',
			'slug' => 'nosrat',
			'slug_alt' => 'nosrat',
			'status' => 'p'
		], [
			'id' => 347,
			'city_id' => 365,
			'name' => 'نظام آباد',
			'slug' => 'nezam-abad',
			'slug_alt' => 'nezam-abad',
			'status' => 'p'
		], [
			'id' => 348,
			'city_id' => 365,
			'name' => 'نعمت آباد',
			'slug' => 'nemat-abad',
			'slug_alt' => 'nemat-abad',
			'status' => 'p'
		], [
			'id' => 349,
			'city_id' => 365,
			'name' => 'نواب',
			'slug' => 'shahid-navab-safavi',
			'slug_alt' => 'navvab',
			'status' => 'p'
		], [
			'id' => 350,
			'city_id' => 365,
			'name' => 'نیاوران',
			'slug' => 'niavaran',
			'slug_alt' => 'niavaran',
			'status' => 'p'
		], [
			'id' => 351,
			'city_id' => 365,
			'name' => 'نیرو هوایی',
			'slug' => 'niroo-havayi',
			'slug_alt' => 'niroo-havayi',
			'status' => 'p'
		], [
			'id' => 352,
			'city_id' => 365,
			'name' => 'نیلوفر',
			'slug' => 'niloufar',
			'slug_alt' => 'niloufar',
			'status' => 'p'
		], [
			'id' => 353,
			'city_id' => 365,
			'name' => 'وحیدیه',
			'slug' => 'vahidiyeh',
			'slug_alt' => 'vahidiyeh',
			'status' => 'p'
		], [
			'id' => 354,
			'city_id' => 365,
			'name' => 'ورامین',
			'slug' => 'varamin',
			'slug_alt' => 'varamin',
			'status' => 'p'
		], [
			'id' => 355,
			'city_id' => 365,
			'name' => 'وردآورد',
			'slug' => 'vardavard',
			'slug_alt' => 'vardavard',
			'status' => 'p'
		], [
			'id' => 356,
			'city_id' => 365,
			'name' => 'وصفنارد',
			'slug' => 'vasfenard',
			'slug_alt' => 'vasfenard',
			'status' => 'p'
		], [
			'id' => 357,
			'city_id' => 365,
			'name' => 'ولنجک',
			'slug' => 'velenjak',
			'slug_alt' => 'velenjak',
			'status' => 'p'
		], [
			'id' => 358,
			'city_id' => 365,
			'name' => 'ونک',
			'slug' => 'vanak',
			'slug_alt' => 'vanak',
			'status' => 'p'
		], [
			'id' => 359,
			'city_id' => 365,
			'name' => 'هاشمی',
			'slug' => 'hashemi',
			'slug_alt' => 'hashemi',
			'status' => 'p'
		], [
			'id' => 360,
			'city_id' => 365,
			'name' => 'هاشم آباد',
			'slug' => 'hashem-abad',
			'slug_alt' => 'hashem-abad',
			'status' => 'p'
		], [
			'id' => 361,
			'city_id' => 365,
			'name' => 'هروی',
			'slug' => 'heravi',
			'slug_alt' => 'heravi',
			'status' => 'p'
		], [
			'id' => 362,
			'city_id' => 365,
			'name' => 'هزارسنگ',
			'slug' => 'hezarsang',
			'slug_alt' => 'hezarsang',
			'status' => 'p'
		], [
			'id' => 363,
			'city_id' => 365,
			'name' => 'هفت چنار',
			'slug' => 'haftchenar',
			'slug_alt' => 'haftchenar',
			'status' => 'p'
		], [
			'id' => 364,
			'city_id' => 365,
			'name' => 'هفت حوض',
			'slug' => 'haft-hoz',
			'slug_alt' => 'hafthoz',
			'status' => 'p'
		], [
			'id' => 365,
			'city_id' => 365,
			'name' => 'هوانیروز',
			'slug' => 'havanirooz',
			'slug_alt' => 'havanirooz',
			'status' => 'p'
		], [
			'id' => 366,
			'city_id' => 365,
			'name' => 'یاخچی آباد',
			'slug' => 'yakhchi-abad',
			'slug_alt' => 'yakhchi-abad',
			'status' => 'p'
		], [
			'id' => 367,
			'city_id' => 365,
			'name' => 'یافت آباد',
			'slug' => 'yaftabad',
			'slug_alt' => 'yaftabad',
			'status' => 'p'
		], [
			'id' => 368,
			'city_id' => 365,
			'name' => 'یوسف آباد',
			'slug' => 'yousef-abad',
			'slug_alt' => 'yousef-abad',
			'status' => 'p'
		], [
			'id' => 369,
			'city_id' => 356,
			'name' => '۳۵۰ متری',
			'slug' => '350-metri',
			'slug_alt' => '350-metri',
			'status' => 'p'
		], [
			'id' => 370,
			'city_id' => 356,
			'name' => 'آزادگان',
			'slug' => 'azadegan',
			'slug_alt' => 'azadegan',
			'status' => 'p'
		], [
			'id' => 371,
			'city_id' => 356,
			'name' => 'آق تپه',
			'slug' => 'aq-tappeh',
			'slug_alt' => 'aq-tappeh',
			'status' => 'p'
		], [
			'id' => 372,
			'city_id' => 356,
			'name' => 'اتحاد',
			'slug' => 'ettehad',
			'slug_alt' => 'ettehad',
			'status' => 'p'
		], [
			'id' => 373,
			'city_id' => 356,
			'name' => 'احدآباد',
			'slug' => 'ahadabad',
			'slug_alt' => 'ahadabad',
			'status' => 'p'
		], [
			'id' => 374,
			'city_id' => 356,
			'name' => 'اخترآباد',
			'slug' => 'akhtarabad',
			'slug_alt' => 'akhtarabad',
			'status' => 'p'
		], [
			'id' => 375,
			'city_id' => 356,
			'name' => 'اخگرآباد',
			'slug' => 'akhgarabad',
			'slug_alt' => 'akhgarabad',
			'status' => 'p'
		], [
			'id' => 376,
			'city_id' => 356,
			'name' => 'اسدآباد',
			'slug' => 'asadabad-karaj',
			'slug_alt' => 'asadabad',
			'status' => 'p'
		], [
			'id' => 377,
			'city_id' => 356,
			'name' => 'اسلام آباد',
			'slug' => 'eslamabad',
			'slug_alt' => 'eslamabad',
			'status' => 'p'
		], [
			'id' => 378,
			'city_id' => 356,
			'name' => 'اصفهانی ها',
			'slug' => 'esfahaniha',
			'slug_alt' => 'esfahaniha',
			'status' => 'p'
		], [
			'id' => 379,
			'city_id' => 356,
			'name' => 'اکبرآباد',
			'slug' => 'akbarabad',
			'slug_alt' => 'akbarabad',
			'status' => 'p'
		], [
			'id' => 380,
			'city_id' => 356,
			'name' => 'باغستان',
			'slug' => 'baghestan',
			'slug_alt' => 'baghestan',
			'status' => 'p'
		], [
			'id' => 381,
			'city_id' => 356,
			'name' => 'برغان',
			'slug' => 'Baraghan',
			'slug_alt' => 'Baraghan',
			'status' => 'p'
		], [
			'id' => 382,
			'city_id' => 356,
			'name' => 'بهار',
			'slug' => 'bahar-karaj',
			'slug_alt' => 'bahar',
			'status' => 'p'
		], [
			'id' => 383,
			'city_id' => 356,
			'name' => 'پیشاهنگی',
			'slug' => 'pishahangi',
			'slug_alt' => 'pishahangi',
			'status' => 'p'
		], [
			'id' => 384,
			'city_id' => 356,
			'name' => 'جهان شهر',
			'slug' => 'jahanshahr',
			'slug_alt' => 'jahanshahr',
			'status' => 'p'
		], [
			'id' => 385,
			'city_id' => 356,
			'name' => 'چمن',
			'slug' => 'chaman',
			'slug_alt' => 'chaman',
			'status' => 'p'
		], [
			'id' => 386,
			'city_id' => 356,
			'name' => 'چهارصد دستگاه',
			'slug' => 'chaharsad-dastgah-karaj',
			'slug_alt' => 'chaharsad-dastgah',
			'status' => 'p'
		], [
			'id' => 387,
			'city_id' => 356,
			'name' => 'حسین آباد',
			'slug' => 'hosseinabad',
			'slug_alt' => 'hosseinabad',
			'status' => 'p'
		], [
			'id' => 388,
			'city_id' => 356,
			'name' => 'حصارک',
			'slug' => 'hesarak',
			'slug_alt' => 'hesarak',
			'status' => 'p'
		], [
			'id' => 389,
			'city_id' => 356,
			'name' => 'حیدرآباد',
			'slug' => 'hyderabad',
			'slug_alt' => 'hyderabad',
			'status' => 'p'
		], [
			'id' => 390,
			'city_id' => 356,
			'name' => 'خرمدشت',
			'slug' => 'khorramdasht',
			'slug_alt' => 'khorramdasht',
			'status' => 'p'
		], [
			'id' => 391,
			'city_id' => 356,
			'name' => 'درختی',
			'slug' => 'derakhti',
			'slug_alt' => 'derakhti',
			'status' => 'p'
		], [
			'id' => 392,
			'city_id' => 356,
			'name' => 'دولت آباد',
			'slug' => 'dowlatabad-karaj',
			'slug_alt' => 'dowlatabad',
			'status' => 'p'
		], [
			'id' => 393,
			'city_id' => 356,
			'name' => 'دهقان ویلا',
			'slug' => 'dehghanvilla',
			'slug_alt' => 'dehghanvila',
			'status' => 'p'
		], [
			'id' => 394,
			'city_id' => 356,
			'name' => 'رجب آباد',
			'slug' => 'rajababad',
			'slug_alt' => 'rajababad',
			'status' => 'p'
		], [
			'id' => 395,
			'city_id' => 356,
			'name' => 'ساسانی',
			'slug' => 'sassani',
			'slug_alt' => 'sasani',
			'status' => 'p'
		], [
			'id' => 396,
			'city_id' => 356,
			'name' => 'ساماندهی',
			'slug' => 'samandehi',
			'slug_alt' => 'samandehi',
			'status' => 'p'
		], [
			'id' => 397,
			'city_id' => 356,
			'name' => 'شاهین ویلا',
			'slug' => 'shahinvilla',
			'slug_alt' => 'shahinvila',
			'status' => 'p'
		], [
			'id' => 398,
			'city_id' => 356,
			'name' => 'شعبان آباد',
			'slug' => 'shabanabad',
			'slug_alt' => 'shabanabad',
			'status' => 'p'
		], [
			'id' => 399,
			'city_id' => 356,
			'name' => 'شهر جدید اندیشه',
			'slug' => 'andishehnewcity',
			'slug_alt' => 'andisheh-new-town',
			'status' => 'p'
		], [
			'id' => 400,
			'city_id' => 356,
			'name' => 'شهر جدید هشتگرد',
			'slug' => 'hashtgerdnewcity',
			'slug_alt' => 'hashtgerd-new-city',
			'status' => 'p'
		], [
			'id' => 401,
			'city_id' => 356,
			'name' => 'شهرک آسمان',
			'slug' => 'aseman-town',
			'slug_alt' => 'aseman-town',
			'status' => 'p'
		], [
			'id' => 402,
			'city_id' => 356,
			'name' => 'شهرک ابریشم',
			'slug' => 'abrisham',
			'slug_alt' => 'abrisham',
			'status' => 'p'
		], [
			'id' => 403,
			'city_id' => 356,
			'name' => 'شهرک استادان',
			'slug' => 'shahrak-ostadan',
			'slug_alt' => 'shahrak-ostadan',
			'status' => 'p'
		], [
			'id' => 404,
			'city_id' => 356,
			'name' => 'شهرک البرز',
			'slug' => 'shahrak-alborz',
			'slug_alt' => 'shahrak-alborz',
			'status' => 'p'
		], [
			'id' => 405,
			'city_id' => 356,
			'name' => 'شهرک امام رضا',
			'slug' => 'shahrak-imam-reza',
			'slug_alt' => 'shahrak-imam-reza',
			'status' => 'p'
		], [
			'id' => 406,
			'city_id' => 356,
			'name' => 'شهرک اوج',
			'slug' => 'owjtown',
			'slug_alt' => 'shahrak-owj',
			'status' => 'p'
		], [
			'id' => 407,
			'city_id' => 356,
			'name' => 'شهرک بنفشه',
			'slug' => 'banafsheh',
			'slug_alt' => 'banafsheh',
			'status' => 'p'
		], [
			'id' => 408,
			'city_id' => 356,
			'name' => 'شهرک بهارستان',
			'slug' => 'baharestan-industrial-town',
			'slug_alt' => 'baharestan-industrial-town',
			'status' => 'p'
		], [
			'id' => 409,
			'city_id' => 356,
			'name' => 'شهرک جهان نما',
			'slug' => 'jahan-nama',
			'slug_alt' => 'jahan-nama',
			'status' => 'p'
		], [
			'id' => 410,
			'city_id' => 356,
			'name' => 'شهرک رازی',
			'slug' => 'raazi-town',
			'slug_alt' => 'raazi-town',
			'status' => 'p'
		], [
			'id' => 411,
			'city_id' => 356,
			'name' => 'شهرک سهرابیه',
			'slug' => 'shahrak-sohrabiyeh',
			'slug_alt' => 'shahrak-sohrabiyeh',
			'status' => 'p'
		], [
			'id' => 412,
			'city_id' => 356,
			'name' => 'شهرک ظفر',
			'slug' => 'shahrak-zafar',
			'slug_alt' => 'shahrak-zafar',
			'status' => 'p'
		], [
			'id' => 413,
			'city_id' => 356,
			'name' => 'شهرک علی ابن ابیطالب',
			'slug' => 'shahrak-ali-ebn-abitaleb',
			'slug_alt' => 'shahrak-ali-ebn-abitaleb',
			'status' => 'p'
		], [
			'id' => 414,
			'city_id' => 356,
			'name' => 'شهرک فهمیده',
			'slug' => 'shahrake-fahmideh',
			'slug_alt' => 'shahrake-fahmideh',
			'status' => 'p'
		], [
			'id' => 415,
			'city_id' => 356,
			'name' => 'شهرک گلها',
			'slug' => 'golha',
			'slug_alt' => 'golha',
			'status' => 'p'
		], [
			'id' => 416,
			'city_id' => 356,
			'name' => 'شهرک نهال و بذر',
			'slug' => 'shahrak-nahal-va-bazr',
			'slug_alt' => 'shahrak-nahal-va-bazr',
			'status' => 'p'
		], [
			'id' => 417,
			'city_id' => 356,
			'name' => 'شهرک وحدت',
			'slug' => 'vahdattown',
			'slug_alt' => 'vahdat-town',
			'status' => 'p'
		], [
			'id' => 418,
			'city_id' => 356,
			'name' => 'شهرک یاس',
			'slug' => 'shahrak-yas',
			'slug_alt' => 'shahrak-yas',
			'status' => 'p'
		], [
			'id' => 419,
			'city_id' => 356,
			'name' => 'شهریار',
			'slug' => 'shahriar-karaj',
			'slug_alt' => 'shahriar-karaj',
			'status' => 'p'
		], [
			'id' => 420,
			'city_id' => 356,
			'name' => 'طالقانی',
			'slug' => 'taleqani-karaj',
			'slug_alt' => 'taleghani-karaj',
			'status' => 'p'
		], [
			'id' => 421,
			'city_id' => 356,
			'name' => 'عظیمیه',
			'slug' => 'azimieh',
			'slug_alt' => 'azimieh',
			'status' => 'p'
		], [
			'id' => 422,
			'city_id' => 356,
			'name' => 'فردیس',
			'slug' => 'fardis',
			'slug_alt' => 'fardis',
			'status' => 'p'
		], [
			'id' => 423,
			'city_id' => 356,
			'name' => 'کرج نو',
			'slug' => 'karaj-no',
			'slug_alt' => 'karaj-no',
			'status' => 'p'
		], [
			'id' => 424,
			'city_id' => 356,
			'name' => 'کلاک بالا',
			'slug' => 'kalak',
			'slug_alt' => 'kalak',
			'status' => 'p'
		], [
			'id' => 425,
			'city_id' => 356,
			'name' => 'کلاک نو',
			'slug' => 'kalak-no',
			'slug_alt' => 'kalak-no',
			'status' => 'p'
		], [
			'id' => 426,
			'city_id' => 356,
			'name' => 'کمال شهر',
			'slug' => 'kamalshahr',
			'slug_alt' => 'kamalshahr',
			'status' => 'p'
		], [
			'id' => 427,
			'city_id' => 356,
			'name' => 'کوی امامیه',
			'slug' => 'kuy-emamiyeh',
			'slug_alt' => 'kuy-emamiyeh',
			'status' => 'p'
		], [
			'id' => 428,
			'city_id' => 356,
			'name' => 'کوی بهار',
			'slug' => 'kuy-bahar',
			'slug_alt' => 'kuy-bahar',
			'status' => 'p'
		], [
			'id' => 429,
			'city_id' => 356,
			'name' => 'کوی زنبق',
			'slug' => 'kuy-zanbaq',
			'slug_alt' => 'kuy-zanbaq',
			'status' => 'p'
		], [
			'id' => 430,
			'city_id' => 356,
			'name' => 'کوی فرهنگ',
			'slug' => 'kuy-farhang',
			'slug_alt' => 'kuy-farhang',
			'status' => 'p'
		], [
			'id' => 431,
			'city_id' => 356,
			'name' => 'کوی فرهنگیان',
			'slug' => 'kuy-farhangian-karaj',
			'slug_alt' => 'kuy-farhangian',
			'status' => 'p'
		], [
			'id' => 432,
			'city_id' => 356,
			'name' => 'کوی کارمندان جنوبی',
			'slug' => 'south-kuy-karmandan',
			'slug_alt' => 'south-kuy-karmandan',
			'status' => 'p'
		], [
			'id' => 433,
			'city_id' => 356,
			'name' => 'کوی کارمندان شمالی',
			'slug' => 'north-kuy-karmandan',
			'slug_alt' => 'north-kuy-karmandan',
			'status' => 'p'
		], [
			'id' => 434,
			'city_id' => 356,
			'name' => 'کوی مدرس',
			'slug' => 'kuy-modarres-karaj',
			'slug_alt' => 'kuy-modarres',
			'status' => 'p'
		], [
			'id' => 435,
			'city_id' => 356,
			'name' => 'کوی مهر',
			'slug' => 'kuy-mehr',
			'slug_alt' => 'kuy-mehr',
			'status' => 'p'
		], [
			'id' => 436,
			'city_id' => 356,
			'name' => 'کیانمهر',
			'slug' => 'kianmehr',
			'slug_alt' => 'kianmehr',
			'status' => 'p'
		], [
			'id' => 437,
			'city_id' => 356,
			'name' => 'گلدشت',
			'slug' => 'goldasht',
			'slug_alt' => 'goldasht',
			'status' => 'p'
		], [
			'id' => 438,
			'city_id' => 356,
			'name' => 'گلستان',
			'slug' => 'golestan-karaj',
			'slug_alt' => 'golestan',
			'status' => 'p'
		], [
			'id' => 439,
			'city_id' => 356,
			'name' => 'گلشهر',
			'slug' => 'golshahr',
			'slug_alt' => 'golshahr',
			'status' => 'p'
		], [
			'id' => 440,
			'city_id' => 356,
			'name' => 'گلشهر ویلا',
			'slug' => 'golshahrvila',
			'slug_alt' => 'golshahrvila',
			'status' => 'p'
		], [
			'id' => 441,
			'city_id' => 356,
			'name' => 'گوهردشت',
			'slug' => 'gohardasht',
			'slug_alt' => 'gohardasht',
			'status' => 'p'
		], [
			'id' => 442,
			'city_id' => 356,
			'name' => 'مارلیک',
			'slug' => 'marlik',
			'slug_alt' => 'marlik',
			'status' => 'p'
		], [
			'id' => 443,
			'city_id' => 356,
			'name' => 'ماهدشت',
			'slug' => 'mahdasht',
			'slug_alt' => 'mahdasht',
			'status' => 'p'
		], [
			'id' => 444,
			'city_id' => 356,
			'name' => 'محمدشهر',
			'slug' => 'mohammadshahr',
			'slug_alt' => 'mohammad-shahr',
			'status' => 'p'
		], [
			'id' => 445,
			'city_id' => 356,
			'name' => 'محمود آباد',
			'slug' => 'mahmodabad',
			'slug_alt' => 'mahmodabad',
			'status' => 'p'
		], [
			'id' => 446,
			'city_id' => 356,
			'name' => 'مشکین دشت',
			'slug' => 'meshkindasht',
			'slug_alt' => 'meshkindasht',
			'status' => 'p'
		], [
			'id' => 447,
			'city_id' => 356,
			'name' => 'مصباح',
			'slug' => 'mesbah',
			'slug_alt' => 'mesbah',
			'status' => 'p'
		], [
			'id' => 448,
			'city_id' => 356,
			'name' => 'ملارد',
			'slug' => 'malard',
			'slug_alt' => 'malard',
			'status' => 'p'
		], [
			'id' => 449,
			'city_id' => 356,
			'name' => 'ملک آباد',
			'slug' => 'malekabad-karaj',
			'slug_alt' => 'malekabad',
			'status' => 'p'
		], [
			'id' => 450,
			'city_id' => 356,
			'name' => 'منظریه',
			'slug' => 'manzarieh',
			'slug_alt' => 'manzariyeh-karaj',
			'status' => 'p'
		], [
			'id' => 451,
			'city_id' => 356,
			'name' => 'مهرشهر - فاز ۱',
			'slug' => 'mehrshahr-1',
			'slug_alt' => 'mehrshahr-1',
			'status' => 'p'
		], [
			'id' => 452,
			'city_id' => 356,
			'name' => 'مهرشهر - فاز ۲',
			'slug' => 'mehrshahr-2',
			'slug_alt' => 'mehrshahr-2',
			'status' => 'p'
		], [
			'id' => 453,
			'city_id' => 356,
			'name' => 'مهرشهر - فاز ۳',
			'slug' => 'mehrshahr-3',
			'slug_alt' => 'mehrshahr-3',
			'status' => 'p'
		], [
			'id' => 454,
			'city_id' => 356,
			'name' => 'مهرشهر - فاز ۴',
			'slug' => 'mehrshahr-4',
			'slug_alt' => 'mehrshahr-4',
			'status' => 'p'
		], [
			'id' => 455,
			'city_id' => 356,
			'name' => 'مهرشهر - فاز ۵',
			'slug' => 'mehrshahr-5',
			'slug_alt' => 'mehrshahr-5',
			'status' => 'p'
		], [
			'id' => 456,
			'city_id' => 356,
			'name' => 'مهرویلا',
			'slug' => 'mehrvilla',
			'slug_alt' => 'mehrvila',
			'status' => 'p'
		], [
			'id' => 457,
			'city_id' => 356,
			'name' => 'ولیعصر',
			'slug' => 'valiasr-karaj',
			'slug_alt' => 'valiasr',
			'status' => 'p'
		], [
			'id' => 458,
			'city_id' => 356,
			'name' => 'هشتگرد',
			'slug' => 'hashtgerd',
			'slug_alt' => 'hashtgerd',
			'status' => 'p'
		], [
			'id' => 459,
			'city_id' => 356,
			'name' => 'هفت تیر',
			'slug' => 'haftetir-karaj',
			'slug_alt' => 'haft-e-tir',
			'status' => 'p'
		], [
			'id' => 460,
			'city_id' => 156,
			'name' => '۱۰ دی',
			'slug' => '10-day',
			'slug_alt' => '10-day',
			'status' => 'p'
		], [
			'id' => 461,
			'city_id' => 156,
			'name' => '۱۷ شهریور',
			'slug' => '17shahrivar',
			'slug_alt' => '17-shahrivar',
			'status' => 'p'
		], [
			'id' => 462,
			'city_id' => 156,
			'name' => 'آبکوه',
			'slug' => 'abkuh',
			'slug_alt' => 'abkuh',
			'status' => 'p'
		], [
			'id' => 463,
			'city_id' => 156,
			'name' => 'آزادشهر',
			'slug' => 'azadshahr',
			'slug_alt' => 'azadshahr',
			'status' => 'p'
		], [
			'id' => 464,
			'city_id' => 156,
			'name' => 'آیت الله خامنه ای',
			'slug' => 'ayatollah-khamenei',
			'slug_alt' => 'ayatollah-khamenei',
			'status' => 'p'
		], [
			'id' => 465,
			'city_id' => 156,
			'name' => 'آیت الله عبادی',
			'slug' => 'ayatollah-ebadi',
			'slug_alt' => 'ayatollah-ebadi',
			'status' => 'p'
		], [
			'id' => 466,
			'city_id' => 156,
			'name' => 'ابوذر',
			'slug' => 'abouzar-mashhad',
			'slug_alt' => 'abouzar',
			'status' => 'p'
		], [
			'id' => 467,
			'city_id' => 156,
			'name' => 'ابوطالب',
			'slug' => 'aboutaleb',
			'slug_alt' => 'abutaleb',
			'status' => 'p'
		], [
			'id' => 468,
			'city_id' => 156,
			'name' => 'احمدآباد',
			'slug' => 'ahmadabad',
			'slug_alt' => 'ahmadabad',
			'status' => 'p'
		], [
			'id' => 469,
			'city_id' => 156,
			'name' => 'ارشاد',
			'slug' => 'ershad',
			'slug_alt' => 'ershad',
			'status' => 'p'
		], [
			'id' => 470,
			'city_id' => 156,
			'name' => 'اروند',
			'slug' => 'arvand',
			'slug_alt' => 'arvand',
			'status' => 'p'
		], [
			'id' => 471,
			'city_id' => 156,
			'name' => 'اقبال',
			'slug' => 'eqbal',
			'slug_alt' => 'eqbal',
			'status' => 'p'
		], [
			'id' => 472,
			'city_id' => 156,
			'name' => 'الهیه',
			'slug' => 'elahiyehblvd',
			'slug_alt' => 'elahiyeh-boulevard',
			'status' => 'p'
		], [
			'id' => 473,
			'city_id' => 156,
			'name' => 'امام خمینی',
			'slug' => 'emamkhomeini',
			'slug_alt' => 'emam-khomeini',
			'status' => 'p'
		], [
			'id' => 474,
			'city_id' => 156,
			'name' => 'امام رضا',
			'slug' => 'emamreza',
			'slug_alt' => 'imam-reza',
			'status' => 'p'
		], [
			'id' => 475,
			'city_id' => 156,
			'name' => 'امیرآباد',
			'slug' => 'amirabad-mashhad',
			'slug_alt' => 'amirabad',
			'status' => 'p'
		], [
			'id' => 476,
			'city_id' => 156,
			'name' => 'امیریه',
			'slug' => 'amiriyeh-mashhad',
			'slug_alt' => 'amiriyeh',
			'status' => 'p'
		], [
			'id' => 477,
			'city_id' => 156,
			'name' => 'انصار',
			'slug' => 'ansar-mashhad',
			'slug_alt' => 'ansar',
			'status' => 'p'
		], [
			'id' => 478,
			'city_id' => 156,
			'name' => 'انقلاب',
			'slug' => 'enqelab-mashhad',
			'slug_alt' => 'enqelab',
			'status' => 'p'
		], [
			'id' => 479,
			'city_id' => 156,
			'name' => 'ایثار',
			'slug' => 'isar',
			'slug_alt' => 'isar',
			'status' => 'p'
		], [
			'id' => 480,
			'city_id' => 156,
			'name' => 'ایثارگران',
			'slug' => 'isargaran',
			'slug_alt' => 'isargaran',
			'status' => 'p'
		], [
			'id' => 481,
			'city_id' => 156,
			'name' => 'ایمان',
			'slug' => 'iman',
			'slug_alt' => 'iman',
			'status' => 'p'
		], [
			'id' => 482,
			'city_id' => 156,
			'name' => 'ایوان',
			'slug' => 'ivan',
			'slug_alt' => 'ivan',
			'status' => 'p'
		], [
			'id' => 483,
			'city_id' => 156,
			'name' => 'باغ ملک آباد',
			'slug' => 'malek-abad-garden',
			'slug_alt' => 'malek-abad-garden',
			'status' => 'p'
		], [
			'id' => 484,
			'city_id' => 156,
			'name' => 'باهنر',
			'slug' => 'bahonar-mashhad',
			'slug_alt' => 'bahonar',
			'status' => 'p'
		], [
			'id' => 485,
			'city_id' => 156,
			'name' => 'بلال',
			'slug' => 'balal',
			'slug_alt' => 'balal',
			'status' => 'p'
		], [
			'id' => 486,
			'city_id' => 156,
			'name' => 'بلوار توس',
			'slug' => 'bolvartoos',
			'slug_alt' => 'toos-boulevard',
			'status' => 'p'
		], [
			'id' => 487,
			'city_id' => 156,
			'name' => 'بلوار سجاد',
			'slug' => 'sadjadshahr',
			'slug_alt' => 'sajjad-shahr',
			'status' => 'p'
		], [
			'id' => 488,
			'city_id' => 156,
			'name' => 'بهاران',
			'slug' => 'baharan-mashhad',
			'slug_alt' => 'baharan',
			'status' => 'p'
		], [
			'id' => 489,
			'city_id' => 156,
			'name' => 'بهارستان',
			'slug' => 'baharestan-mashhad',
			'slug_alt' => 'baharestan',
			'status' => 'p'
		], [
			'id' => 490,
			'city_id' => 156,
			'name' => 'بهشتی',
			'slug' => 'beheshti-mashhad',
			'slug_alt' => 'beheshti',
			'status' => 'p'
		], [
			'id' => 491,
			'city_id' => 156,
			'name' => 'بهمن',
			'slug' => 'bahman',
			'slug_alt' => 'bahman',
			'status' => 'p'
		], [
			'id' => 492,
			'city_id' => 156,
			'name' => 'پردیس',
			'slug' => 'pardis-mashhad',
			'slug_alt' => 'pardis',
			'status' => 'p'
		], [
			'id' => 493,
			'city_id' => 156,
			'name' => 'پروین اعتصامی',
			'slug' => 'parvin-etesami',
			'slug_alt' => 'parvin-etesami',
			'status' => 'p'
		], [
			'id' => 494,
			'city_id' => 156,
			'name' => 'پنج تن آل عبا',
			'slug' => 'panj-tan-al-e-abba',
			'slug_alt' => 'panj-tan-al-e-abba',
			'status' => 'p'
		], [
			'id' => 495,
			'city_id' => 156,
			'name' => 'پورسینا',
			'slug' => 'poursina',
			'slug_alt' => 'poursina',
			'status' => 'p'
		], [
			'id' => 496,
			'city_id' => 156,
			'name' => 'تربت حیدریه',
			'slug' => 'torbatheydarieh',
			'slug_alt' => 'torbat-heydariyeh',
			'status' => 'p'
		], [
			'id' => 497,
			'city_id' => 156,
			'name' => 'تلگرد',
			'slug' => 'telgerd',
			'slug_alt' => 'telgerd',
			'status' => 'p'
		], [
			'id' => 498,
			'city_id' => 156,
			'name' => 'ثامن',
			'slug' => 'samen',
			'slug_alt' => 'samen',
			'status' => 'p'
		], [
			'id' => 499,
			'city_id' => 156,
			'name' => 'جانباز',
			'slug' => 'janbaz',
			'slug_alt' => 'janbaz',
			'status' => 'p'
		], [
			'id' => 500,
			'city_id' => 156,
			'name' => 'جنت',
			'slug' => 'jannat',
			'slug_alt' => 'jannat',
			'status' => 'p'
		]]);

		\DB::table('api_districts')->insert([[
			'id' => 501,
			'city_id' => 156,
			'name' => 'چهارباغ',
			'slug' => 'charbagh',
			'slug_alt' => 'charbagh',
			'status' => 'p'
		], [
			'id' => 502,
			'city_id' => 156,
			'name' => 'چهنو',
			'slug' => 'chahnou',
			'slug_alt' => 'chahnou',
			'status' => 'p'
		], [
			'id' => 503,
			'city_id' => 156,
			'name' => 'حجت',
			'slug' => 'hojjat',
			'slug_alt' => 'hojjat',
			'status' => 'p'
		], [
			'id' => 504,
			'city_id' => 156,
			'name' => 'حرم مطهر',
			'slug' => 'holyshrine',
			'slug_alt' => 'holy-shrine',
			'status' => 'p'
		], [
			'id' => 505,
			'city_id' => 156,
			'name' => 'حسین آباد',
			'slug' => 'hoseynabad',
			'slug_alt' => 'hoseynabad',
			'status' => 'p'
		], [
			'id' => 506,
			'city_id' => 156,
			'name' => 'خواجه ربیع',
			'slug' => 'khaje-rabi',
			'slug_alt' => 'khaje-rabi',
			'status' => 'p'
		], [
			'id' => 507,
			'city_id' => 156,
			'name' => 'دانش',
			'slug' => 'danesh',
			'slug_alt' => 'danesh',
			'status' => 'p'
		], [
			'id' => 508,
			'city_id' => 156,
			'name' => 'دانشجو',
			'slug' => 'daneshjoo',
			'slug_alt' => 'daneshjoo',
			'status' => 'p'
		], [
			'id' => 509,
			'city_id' => 156,
			'name' => 'دانشگاه فردوسی مشهد',
			'slug' => 'ferdowsi-university-of-mashhad',
			'slug_alt' => 'ferdowsi-university-of',
			'status' => 'p'
		], [
			'id' => 510,
			'city_id' => 156,
			'name' => 'دروی',
			'slug' => 'kuy-e-daravey',
			'slug_alt' => 'kuy-e-daravey',
			'status' => 'p'
		], [
			'id' => 511,
			'city_id' => 156,
			'name' => 'دهنوی',
			'slug' => 'dehnavi',
			'slug_alt' => 'dehnavi',
			'status' => 'p'
		], [
			'id' => 512,
			'city_id' => 156,
			'name' => 'راه آهن',
			'slug' => 'rahahan',
			'slug_alt' => 'rahahan',
			'status' => 'p'
		], [
			'id' => 513,
			'city_id' => 156,
			'name' => 'راهنمایی',
			'slug' => 'rahnamaei',
			'slug_alt' => 'rahnamaei',
			'status' => 'p'
		], [
			'id' => 514,
			'city_id' => 156,
			'name' => 'رباط طرق',
			'slug' => 'robat-e-Toroq',
			'slug_alt' => 'robat-e-Toroq',
			'status' => 'p'
		], [
			'id' => 515,
			'city_id' => 156,
			'name' => 'رسالت',
			'slug' => 'resalat-mashhad',
			'slug_alt' => 'resalat',
			'status' => 'p'
		], [
			'id' => 516,
			'city_id' => 156,
			'name' => 'رضاشهر',
			'slug' => 'rezashahr',
			'slug_alt' => 'reza-shahr',
			'status' => 'p'
		], [
			'id' => 517,
			'city_id' => 156,
			'name' => 'رضاییه',
			'slug' => 'rezaieyeh',
			'slug_alt' => 'rezaieyeh',
			'status' => 'p'
		], [
			'id' => 518,
			'city_id' => 156,
			'name' => 'سپاد',
			'slug' => 'sepad',
			'slug_alt' => 'sepad',
			'status' => 'p'
		], [
			'id' => 519,
			'city_id' => 156,
			'name' => 'ستاری',
			'slug' => 'sattari',
			'slug_alt' => 'sattari',
			'status' => 'p'
		], [
			'id' => 520,
			'city_id' => 156,
			'name' => 'سجادیه',
			'slug' => 'sajadieh',
			'slug_alt' => 'sajadieh',
			'status' => 'p'
		], [
			'id' => 521,
			'city_id' => 156,
			'name' => 'سعدی',
			'slug' => 'sadi',
			'slug_alt' => 'sadi',
			'status' => 'p'
		], [
			'id' => 522,
			'city_id' => 156,
			'name' => 'سلام',
			'slug' => 'salam',
			'slug_alt' => 'salam',
			'status' => 'p'
		], [
			'id' => 523,
			'city_id' => 156,
			'name' => 'سمرقند',
			'slug' => 'samarghand',
			'slug_alt' => 'samarghand',
			'status' => 'p'
		], [
			'id' => 524,
			'city_id' => 156,
			'name' => 'سناباد',
			'slug' => 'sanabad',
			'slug_alt' => 'sanabaad',
			'status' => 'p'
		], [
			'id' => 525,
			'city_id' => 156,
			'name' => 'سید رضی',
			'slug' => 'seyyedrazi',
			'slug_alt' => 'seyyed-razi',
			'status' => 'p'
		], [
			'id' => 526,
			'city_id' => 156,
			'name' => 'سیدی',
			'slug' => 'Kuy-e-Seyyedi',
			'slug_alt' => 'Kuy-e-Seyyedi',
			'status' => 'p'
		], [
			'id' => 527,
			'city_id' => 156,
			'name' => 'سیس آباد',
			'slug' => 'sis-abad',
			'slug_alt' => 'sis-abad',
			'status' => 'p'
		], [
			'id' => 528,
			'city_id' => 156,
			'name' => 'شاندیز',
			'slug' => 'shandiz',
			'slug_alt' => 'shandiz',
			'status' => 'p'
		], [
			'id' => 529,
			'city_id' => 156,
			'name' => 'شفا',
			'slug' => 'shafa',
			'slug_alt' => 'shafa',
			'status' => 'p'
		], [
			'id' => 530,
			'city_id' => 156,
			'name' => 'شهرآرا',
			'slug' => 'shahrara-mashhad',
			'slug_alt' => 'shahrara',
			'status' => 'p'
		], [
			'id' => 531,
			'city_id' => 156,
			'name' => 'شهرک ابوذر',
			'slug' => 'shahrak-e-abuzar',
			'slug_alt' => 'shahrak-e-abuzar',
			'status' => 'p'
		], [
			'id' => 532,
			'city_id' => 156,
			'name' => 'شهرک شهید رجایی',
			'slug' => 'rajaee',
			'slug_alt' => 'shahrak-rajayi',
			'status' => 'p'
		], [
			'id' => 533,
			'city_id' => 156,
			'name' => 'شهرک شیرین',
			'slug' => 'Shahrak-e-Shirin',
			'slug_alt' => 'Shahrak-e-Shirin',
			'status' => 'p'
		], [
			'id' => 534,
			'city_id' => 156,
			'name' => 'شهرک طالقانی',
			'slug' => 'Shahrak-e-Taleqani',
			'slug_alt' => 'Shahrak-e-Taleqani',
			'status' => 'p'
		], [
			'id' => 535,
			'city_id' => 156,
			'name' => 'شهید آوینی',
			'slug' => 'shahid-avini-mashhad',
			'slug_alt' => 'shahid-avini',
			'status' => 'p'
		], [
			'id' => 536,
			'city_id' => 156,
			'name' => 'شهید قربانی',
			'slug' => 'shahid-qorbani',
			'slug_alt' => 'shahid-qorbani',
			'status' => 'p'
		], [
			'id' => 537,
			'city_id' => 156,
			'name' => 'شهید مطهری شمالی',
			'slug' => 'north-shahid-mottahari',
			'slug_alt' => 'north-shahid-mottahari',
			'status' => 'p'
		], [
			'id' => 538,
			'city_id' => 156,
			'name' => 'شهید معقول',
			'slug' => 'shahid-maqoul',
			'slug_alt' => 'shahid-maqoul',
			'status' => 'p'
		], [
			'id' => 539,
			'city_id' => 156,
			'name' => 'شهید هنرور',
			'slug' => 'shahid-honarvar',
			'slug_alt' => 'shahid-honarvar',
			'status' => 'p'
		], [
			'id' => 540,
			'city_id' => 156,
			'name' => 'شیرودی',
			'slug' => 'shiroudi',
			'slug_alt' => 'shiroudi',
			'status' => 'p'
		], [
			'id' => 541,
			'city_id' => 156,
			'name' => 'صدف',
			'slug' => 'sadaf',
			'slug_alt' => 'sadaf',
			'status' => 'p'
		], [
			'id' => 542,
			'city_id' => 156,
			'name' => 'صیاد شیرازی',
			'slug' => 'sayyadshirazi',
			'slug_alt' => 'sayyad-shirazi',
			'status' => 'p'
		], [
			'id' => 543,
			'city_id' => 156,
			'name' => 'طبرسی',
			'slug' => 'tabarsi',
			'slug_alt' => 'tabarsi',
			'status' => 'p'
		], [
			'id' => 544,
			'city_id' => 156,
			'name' => 'طبرسی شمالی',
			'slug' => 'north-tabars',
			'slug_alt' => 'north-tabars',
			'status' => 'p'
		], [
			'id' => 545,
			'city_id' => 156,
			'name' => 'طرق',
			'slug' => 'toroq',
			'slug_alt' => 'toroq',
			'status' => 'p'
		], [
			'id' => 546,
			'city_id' => 156,
			'name' => 'طرقبه',
			'slug' => 'torghabeh',
			'slug_alt' => 'torghabeh',
			'status' => 'p'
		], [
			'id' => 547,
			'city_id' => 156,
			'name' => 'عامل',
			'slug' => 'amel',
			'slug_alt' => 'amel',
			'status' => 'p'
		], [
			'id' => 548,
			'city_id' => 156,
			'name' => 'عباس آباد',
			'slug' => 'abbas-abad-mashhad',
			'slug_alt' => 'abbas-abad',
			'status' => 'p'
		], [
			'id' => 549,
			'city_id' => 156,
			'name' => 'عبدالمطلب',
			'slug' => 'abdolmotalleb',
			'slug_alt' => 'abdol-motalleb',
			'status' => 'p'
		], [
			'id' => 550,
			'city_id' => 156,
			'name' => 'عسگریه',
			'slug' => 'asgariyeh',
			'slug_alt' => 'asgariyeh',
			'status' => 'p'
		], [
			'id' => 551,
			'city_id' => 156,
			'name' => 'عنصری',
			'slug' => 'onsori',
			'slug_alt' => 'onsori',
			'status' => 'p'
		], [
			'id' => 552,
			'city_id' => 156,
			'name' => 'عیدگاه',
			'slug' => 'eidgah',
			'slug_alt' => 'eidgah',
			'status' => 'p'
		], [
			'id' => 553,
			'city_id' => 156,
			'name' => 'فارغ التحصیلان',
			'slug' => 'fareqoltahsilan',
			'slug_alt' => 'fareqoltahsilan',
			'status' => 'p'
		], [
			'id' => 554,
			'city_id' => 156,
			'name' => 'فاطمیه',
			'slug' => 'fatemiye',
			'slug_alt' => 'fatemiye',
			'status' => 'p'
		], [
			'id' => 555,
			'city_id' => 156,
			'name' => 'فدک',
			'slug' => 'fadak-mashhad',
			'slug_alt' => 'fadak',
			'status' => 'p'
		], [
			'id' => 556,
			'city_id' => 156,
			'name' => 'فرامرز عباسی',
			'slug' => 'faramarzabbasi',
			'slug_alt' => 'faramaz-abbasi',
			'status' => 'p'
		], [
			'id' => 557,
			'city_id' => 156,
			'name' => 'فرودگاه',
			'slug' => 'mashhad-hashemi-nejad-international-airport',
			'slug_alt' => 'mashhad-hashemi-nejad-international-airport',
			'status' => 'p'
		], [
			'id' => 558,
			'city_id' => 156,
			'name' => 'فرهنگ',
			'slug' => 'farhang',
			'slug_alt' => 'farhang',
			'status' => 'p'
		], [
			'id' => 559,
			'city_id' => 156,
			'name' => 'فلسطین',
			'slug' => 'felestin',
			'slug_alt' => 'felestin',
			'status' => 'p'
		], [
			'id' => 560,
			'city_id' => 156,
		'name' => 'فلکه برق (میدان بسیج)',
			'slug' => 'barqsquare',
			'slug_alt' => 'barq-square',
			'status' => 'p'
		], [
			'id' => 561,
			'city_id' => 156,
		'name' => 'فلکه ضد (۱۵ خرداد)',
			'slug' => 'falakehzed',
			'slug_alt' => 'zed-square',
			'status' => 'p'
		], [
			'id' => 562,
			'city_id' => 156,
		'name' => 'قاسم آباد (شهرک غرب)',
			'slug' => 'ghasemabad',
			'slug_alt' => 'ghasem-abad',
			'status' => 'p'
		], [
			'id' => 563,
			'city_id' => 156,
			'name' => 'قوچان',
			'slug' => 'ghoochan',
			'slug_alt' => 'quchan',
			'status' => 'p'
		], [
			'id' => 564,
			'city_id' => 156,
			'name' => 'کارگران',
			'slug' => 'kuy-e-karagaran',
			'slug_alt' => 'kuy-e-karagaran',
			'status' => 'p'
		], [
			'id' => 565,
			'city_id' => 156,
			'name' => 'کارمندان اول',
			'slug' => 'karmandan-e-aval',
			'slug_alt' => 'karmandan-e-aval',
			'status' => 'p'
		], [
			'id' => 566,
			'city_id' => 156,
			'name' => 'کارمندان دوم',
			'slug' => 'karmandan-e-dovom',
			'slug_alt' => 'karmandan-e-dovom',
			'status' => 'p'
		], [
			'id' => 567,
			'city_id' => 156,
			'name' => 'کاشمر',
			'slug' => 'kashmar',
			'slug_alt' => 'kashmar',
			'status' => 'p'
		], [
			'id' => 568,
			'city_id' => 156,
			'name' => 'کشاورز',
			'slug' => 'keshavaz',
			'slug_alt' => 'keshavaz',
			'status' => 'p'
		], [
			'id' => 569,
			'city_id' => 156,
			'name' => 'کلاهدوز',
			'slug' => 'kolahdouz',
			'slug_alt' => 'kolahdouz',
			'status' => 'p'
		], [
			'id' => 570,
			'city_id' => 156,
			'name' => 'کوشش',
			'slug' => 'koushesh',
			'slug_alt' => 'koushesh',
			'status' => 'p'
		], [
			'id' => 571,
			'city_id' => 156,
			'name' => 'کوه سنگی',
			'slug' => 'koohsangi',
			'slug_alt' => 'kuh-sangi',
			'status' => 'p'
		], [
			'id' => 572,
			'city_id' => 156,
			'name' => 'کوی امیرالمومنین',
			'slug' => 'kuy-e-amiralmomenin',
			'slug_alt' => 'kuy-e-amiralmomenin',
			'status' => 'p'
		], [
			'id' => 573,
			'city_id' => 156,
			'name' => 'کوی پلیس',
			'slug' => 'kuy-e-police',
			'slug_alt' => 'kuy-e-police',
			'status' => 'p'
		], [
			'id' => 574,
			'city_id' => 156,
			'name' => 'کوی مهدی',
			'slug' => 'kuy-e-mahdi',
			'slug_alt' => 'kuy-mahdi',
			'status' => 'p'
		], [
			'id' => 575,
			'city_id' => 156,
			'name' => 'گاز',
			'slug' => 'eastgaz',
			'slug_alt' => 'east-gaaz',
			'status' => 'p'
		], [
			'id' => 576,
			'city_id' => 156,
			'name' => 'گلبهار',
			'slug' => 'golbahar',
			'slug_alt' => 'golbahar',
			'status' => 'p'
		], [
			'id' => 577,
			'city_id' => 156,
			'name' => 'گلشور',
			'slug' => 'golshour',
			'slug_alt' => 'golshour',
			'status' => 'p'
		], [
			'id' => 578,
			'city_id' => 156,
			'name' => 'گوهرشاد',
			'slug' => 'goharshad',
			'slug_alt' => 'goharshad',
			'status' => 'p'
		], [
			'id' => 579,
			'city_id' => 156,
			'name' => 'مجد',
			'slug' => 'majd',
			'slug_alt' => 'majd',
			'status' => 'p'
		], [
			'id' => 580,
			'city_id' => 156,
			'name' => 'محله امیرالمومنین',
			'slug' => 'kuy-e-amiralmonmenin',
			'slug_alt' => 'kuy-e-amiralmonmenin',
			'status' => 'p'
		], [
			'id' => 581,
			'city_id' => 156,
			'name' => 'محله بالا خیابان',
			'slug' => 'kuy-e-bala-khiaban',
			'slug_alt' => 'kuy-e-bala-khiaban',
			'status' => 'p'
		], [
			'id' => 582,
			'city_id' => 156,
			'name' => 'محله پایین خیابان',
			'slug' => 'kuy-e-paein-khiaban',
			'slug_alt' => 'kuy-e-paein-khiaban',
			'status' => 'p'
		], [
			'id' => 583,
			'city_id' => 156,
			'name' => 'محله پنج تن',
			'slug' => 'kuy-e-panj-tan',
			'slug_alt' => 'kuy-e-panj-tan',
			'status' => 'p'
		], [
			'id' => 584,
			'city_id' => 156,
			'name' => 'محله جاهدشهر',
			'slug' => 'jahedshahr',
			'slug_alt' => 'jahedshahr',
			'status' => 'p'
		], [
			'id' => 585,
			'city_id' => 156,
			'name' => 'محله چهارچشمه',
			'slug' => 'shahrak-e-chahar-cheshmeh',
			'slug_alt' => 'shahrak-e-chahar-cheshmeh',
			'status' => 'p'
		], [
			'id' => 586,
			'city_id' => 156,
			'name' => 'محله رده',
			'slug' => 'kuy-e-raddeh',
			'slug_alt' => 'kuy-e-raddeh',
			'status' => 'p'
		], [
			'id' => 587,
			'city_id' => 156,
			'name' => 'محله سرافرازان',
			'slug' => 'kuy-e-sarafrazan',
			'slug_alt' => 'kuy-e-sarafrazan',
			'status' => 'p'
		], [
			'id' => 588,
			'city_id' => 156,
			'name' => 'محله طلاب',
			'slug' => 'tollab',
			'slug_alt' => 'tollab',
			'status' => 'p'
		], [
			'id' => 589,
			'city_id' => 156,
			'name' => 'محله کوثر',
			'slug' => 'kuy-e-kowsar',
			'slug_alt' => 'kuy-e-kowsar',
			'status' => 'p'
		], [
			'id' => 590,
			'city_id' => 156,
			'name' => 'محله نان رضوی',
			'slug' => 'kuy-e-nane-razavi',
			'slug_alt' => 'kuy-e-nane-razavi',
			'status' => 'p'
		], [
			'id' => 591,
			'city_id' => 156,
			'name' => 'محله نیرو هوایی',
			'slug' => 'shahrak-e-niru-ye-havayi',
			'slug_alt' => 'shahrak-e-niru-ye-havayi',
			'status' => 'p'
		], [
			'id' => 592,
			'city_id' => 156,
			'name' => 'محله وحید',
			'slug' => 'vahid-mashhad',
			'slug_alt' => 'vahid',
			'status' => 'p'
		], [
			'id' => 593,
			'city_id' => 156,
			'name' => 'محله هنرستان',
			'slug' => 'honarestan',
			'slug_alt' => 'honarestan',
			'status' => 'p'
		], [
			'id' => 594,
			'city_id' => 156,
			'name' => 'محمدآباد',
			'slug' => 'mohammadabad',
			'slug_alt' => 'mohammadabad',
			'status' => 'p'
		], [
			'id' => 595,
			'city_id' => 156,
			'name' => 'مصطفی خمینی',
			'slug' => 'kuy-e-agha-mostafa-khomeini',
			'slug_alt' => 'kuy-e-agha-mostafa-khomeini',
			'status' => 'p'
		], [
			'id' => 596,
			'city_id' => 156,
			'name' => 'مصلی',
			'slug' => 'mosalla',
			'slug_alt' => 'mosalla',
			'status' => 'p'
		], [
			'id' => 597,
			'city_id' => 156,
			'name' => 'مطهری جنوبی',
			'slug' => 'southmotahhari',
			'slug_alt' => 'south-motahari',
			'status' => 'p'
		], [
			'id' => 598,
			'city_id' => 156,
			'name' => 'مقدم',
			'slug' => 'moqadam-mashhad',
			'slug_alt' => 'moqadam',
			'status' => 'p'
		], [
			'id' => 599,
			'city_id' => 156,
			'name' => 'موسوی قوچانی',
			'slug' => 'mousavighoochani',
			'slug_alt' => 'mousavi-ghoochani',
			'status' => 'p'
		], [
			'id' => 600,
			'city_id' => 156,
			'name' => 'موعود',
			'slug' => 'mooud',
			'slug_alt' => 'mooud',
			'status' => 'p'
		], [
			'id' => 601,
			'city_id' => 156,
			'name' => 'مهدی آباد',
			'slug' => 'mahdiabad',
			'slug_alt' => 'mahdiabad',
			'status' => 'p'
		], [
			'id' => 602,
			'city_id' => 156,
			'name' => 'مهرآباد',
			'slug' => 'mehrabad',
			'slug_alt' => 'mehrabad',
			'status' => 'p'
		], [
			'id' => 603,
			'city_id' => 156,
			'name' => 'میدان عدل خمینی',
			'slug' => 'adlekhomeinisquare',
			'slug_alt' => 'meydan-adl-khomeini',
			'status' => 'p'
		], [
			'id' => 604,
			'city_id' => 156,
			'name' => 'نمایشگاه بین المللی مشهد',
			'slug' => 'mashhad-international-exhibition',
			'slug_alt' => 'mashhad-international-exhibition',
			'status' => 'p'
		], [
			'id' => 605,
			'city_id' => 156,
			'name' => 'نوغان',
			'slug' => 'noghan',
			'slug_alt' => 'noghan',
			'status' => 'p'
		], [
			'id' => 606,
			'city_id' => 156,
			'name' => 'نوفل لوشاتو',
			'slug' => 'nofellowshatow',
			'slug_alt' => 'nofel-loshato',
			'status' => 'p'
		], [
			'id' => 607,
			'city_id' => 156,
			'name' => 'نیزه',
			'slug' => 'neyzeh',
			'slug_alt' => 'neyzeh',
			'status' => 'p'
		], [
			'id' => 608,
			'city_id' => 156,
			'name' => 'وکیل آباد',
			'slug' => 'vakilabad',
			'slug_alt' => 'vakilabad',
			'status' => 'p'
		], [
			'id' => 609,
			'city_id' => 156,
			'name' => 'ولیعصر',
			'slug' => 'valiasr-mashhad',
			'slug_alt' => 'valiasr',
			'status' => 'p'
		], [
			'id' => 610,
			'city_id' => 156,
			'name' => 'هاشمیه',
			'slug' => 'hashemieh',
			'slug_alt' => 'hashemiye',
			'status' => 'p'
		], [
			'id' => 611,
			'city_id' => 156,
			'name' => 'هاشمی نژاد',
			'slug' => 'shahrak-e-hashmenizhad',
			'slug_alt' => 'shahrak-e-hashmenizhad',
			'status' => 'p'
		], [
			'id' => 612,
			'city_id' => 156,
			'name' => 'هفت تیر',
			'slug' => 'haftetir',
			'slug_alt' => 'haft-e-tir',
			'status' => 'p'
		], [
			'id' => 613,
			'city_id' => 244,
			'name' => 'آبشار',
			'slug' => 'abshar-isfahan',
			'slug_alt' => 'abshar',
			'status' => 'p'
		], [
			'id' => 614,
			'city_id' => 244,
			'name' => 'آذر',
			'slug' => 'azar-isfahan',
			'slug_alt' => 'azar',
			'status' => 'p'
		], [
			'id' => 615,
			'city_id' => 244,
			'name' => 'آزادان',
			'slug' => 'azadan',
			'slug_alt' => 'azadan',
			'status' => 'p'
		], [
			'id' => 616,
			'city_id' => 244,
			'name' => 'آزادگان',
			'slug' => 'azadegan-isfahan',
			'slug_alt' => 'azadegan',
			'status' => 'p'
		], [
			'id' => 617,
			'city_id' => 244,
			'name' => 'آفاران',
			'slug' => 'afaran',
			'slug_alt' => 'afaran',
			'status' => 'p'
		], [
			'id' => 618,
			'city_id' => 244,
			'name' => 'آینه خانه',
			'slug' => 'aineh-khaneh',
			'slug_alt' => 'aineh-khaneh',
			'status' => 'p'
		], [
			'id' => 619,
			'city_id' => 244,
			'name' => 'ابر',
			'slug' => 'abr',
			'slug_alt' => 'abr',
			'status' => 'p'
		], [
			'id' => 620,
			'city_id' => 244,
			'name' => 'احمدآباد',
			'slug' => 'ahmad-abad-isfahan',
			'slug_alt' => 'ahmad-abad',
			'status' => 'p'
		], [
			'id' => 621,
			'city_id' => 244,
			'name' => 'ارداجی',
			'slug' => 'ardaji',
			'slug_alt' => 'ardaji',
			'status' => 'p'
		], [
			'id' => 622,
			'city_id' => 244,
			'name' => 'ارغوانیه',
			'slug' => 'arghavanieh',
			'slug_alt' => 'arghavanieh',
			'status' => 'p'
		], [
			'id' => 623,
			'city_id' => 244,
			'name' => 'اشراق',
			'slug' => 'eshragh',
			'slug_alt' => 'eshragh',
			'status' => 'p'
		], [
			'id' => 624,
			'city_id' => 244,
			'name' => 'الیادران',
			'slug' => 'elyderan',
			'slug_alt' => 'elyderan',
			'status' => 'p'
		], [
			'id' => 625,
			'city_id' => 244,
			'name' => 'امیریه',
			'slug' => 'amiriyeh-isfahan',
			'slug_alt' => 'amiriyeh',
			'status' => 'p'
		], [
			'id' => 626,
			'city_id' => 244,
			'name' => 'امین آباد',
			'slug' => 'amin-abad',
			'slug_alt' => 'amin-abad',
			'status' => 'p'
		], [
			'id' => 627,
			'city_id' => 244,
			'name' => 'اندوان',
			'slug' => 'andevan',
			'slug_alt' => 'andevan',
			'status' => 'p'
		], [
			'id' => 628,
			'city_id' => 244,
			'name' => 'بابوکان',
			'slug' => 'babukan',
			'slug_alt' => 'babukan',
			'status' => 'p'
		], [
			'id' => 629,
			'city_id' => 244,
			'name' => 'باتون',
			'slug' => 'batoun',
			'slug_alt' => 'batoun',
			'status' => 'p'
		], [
			'id' => 630,
			'city_id' => 244,
			'name' => 'بازار',
			'slug' => 'bazzar',
			'slug_alt' => 'bazzar',
			'status' => 'p'
		], [
			'id' => 631,
			'city_id' => 244,
			'name' => 'بازوگاه',
			'slug' => 'bazougah',
			'slug_alt' => 'bazougah',
			'status' => 'p'
		], [
			'id' => 632,
			'city_id' => 244,
			'name' => 'باغ دریاچه',
			'slug' => 'bagh-daryacheh',
			'slug_alt' => 'bagh-daryacheh',
			'status' => 'p'
		], [
			'id' => 633,
			'city_id' => 244,
			'name' => 'باغ زرشک',
			'slug' => 'bagh-zereshk',
			'slug_alt' => 'bagh-zereshk',
			'status' => 'p'
		], [
			'id' => 634,
			'city_id' => 244,
			'name' => 'باغ زیار',
			'slug' => 'bagh-ziar',
			'slug_alt' => 'bagh-ziar',
			'status' => 'p'
		], [
			'id' => 635,
			'city_id' => 244,
			'name' => 'باغ غدیر',
			'slug' => 'bagh-ghadir',
			'slug_alt' => 'bagh-ghadir',
			'status' => 'p'
		], [
			'id' => 636,
			'city_id' => 244,
			'name' => 'باغ فدک',
			'slug' => 'bagh-fadak',
			'slug_alt' => 'bagh-fadak',
			'status' => 'p'
		], [
			'id' => 637,
			'city_id' => 244,
			'name' => 'باغ فردوس',
			'slug' => 'bagh-ferdows-isfahan',
			'slug_alt' => 'bagh-ferdows',
			'status' => 'p'
		], [
			'id' => 638,
			'city_id' => 244,
			'name' => 'باغ نگار',
			'slug' => 'bagh-negar',
			'slug_alt' => 'bagh-negar',
			'status' => 'p'
		], [
			'id' => 639,
			'city_id' => 244,
			'name' => 'باقوشخانه',
			'slug' => 'baghoush-khaneh',
			'slug_alt' => 'baghoush-khaneh',
			'status' => 'p'
		], [
			'id' => 640,
			'city_id' => 244,
			'name' => 'برازنده',
			'slug' => 'barazandeh',
			'slug_alt' => 'barazandeh',
			'status' => 'p'
		], [
			'id' => 641,
			'city_id' => 244,
			'name' => 'برلیان',
			'slug' => 'berelian',
			'slug_alt' => 'berelian',
			'status' => 'p'
		], [
			'id' => 642,
			'city_id' => 244,
			'name' => 'بزرگمهر',
			'slug' => 'bozorgmehr',
			'slug_alt' => 'bozorgmehr',
			'status' => 'p'
		], [
			'id' => 643,
			'city_id' => 244,
			'name' => 'بوزان',
			'slug' => 'buzan',
			'slug_alt' => 'buzan',
			'status' => 'p'
		], [
			'id' => 644,
			'city_id' => 244,
			'name' => 'بهاران',
			'slug' => 'baharan-isfahan',
			'slug_alt' => 'baharan',
			'status' => 'p'
		], [
			'id' => 645,
			'city_id' => 244,
			'name' => 'بهارستان',
			'slug' => 'baharestan-esfahan',
			'slug_alt' => 'baharestan-isfahan',
			'status' => 'p'
		], [
			'id' => 646,
			'city_id' => 244,
			'name' => 'بهار آزادی',
			'slug' => 'bahar-azadi',
			'slug_alt' => 'bahar-azadi',
			'status' => 'p'
		], [
			'id' => 647,
			'city_id' => 244,
			'name' => 'بهرام آباد',
			'slug' => 'bahram-abad',
			'slug_alt' => 'bahram-abad',
			'status' => 'p'
		], [
			'id' => 648,
			'city_id' => 244,
			'name' => 'بیدآباد',
			'slug' => 'bidabad',
			'slug_alt' => 'bid-abad',
			'status' => 'p'
		], [
			'id' => 649,
			'city_id' => 244,
			'name' => 'بیست و چهار متری',
			'slug' => '24-metri',
			'slug_alt' => '24-metri',
			'status' => 'p'
		], [
			'id' => 650,
			'city_id' => 244,
			'name' => 'بیسیم',
			'slug' => 'bisim-isfahan',
			'slug_alt' => 'bisim',
			'status' => 'p'
		], [
			'id' => 651,
			'city_id' => 244,
			'name' => 'بیشه حبیب',
			'slug' => 'bishe-habib',
			'slug_alt' => 'bishe-habib',
			'status' => 'p'
		], [
			'id' => 652,
			'city_id' => 244,
			'name' => 'پا قلعه',
			'slug' => 'pa-ghalea',
			'slug_alt' => 'pa-ghalea',
			'status' => 'p'
		], [
			'id' => 653,
			'city_id' => 244,
			'name' => 'پایین دروازه',
			'slug' => 'paeen-darvazeh',
			'slug_alt' => 'paeen-darvazeh',
			'status' => 'p'
		], [
			'id' => 654,
			'city_id' => 244,
			'name' => 'پرتمان',
			'slug' => 'partman',
			'slug_alt' => 'partman',
			'status' => 'p'
		], [
			'id' => 655,
			'city_id' => 244,
			'name' => 'پزوه',
			'slug' => 'pozveh',
			'slug_alt' => 'pozveh',
			'status' => 'p'
		], [
			'id' => 656,
			'city_id' => 244,
			'name' => 'پینارت',
			'slug' => 'pinart',
			'slug_alt' => 'pinart',
			'status' => 'p'
		], [
			'id' => 657,
			'city_id' => 244,
			'name' => 'تالار',
			'slug' => 'talar',
			'slug_alt' => 'talar',
			'status' => 'p'
		], [
			'id' => 658,
			'city_id' => 244,
			'name' => 'تخت فولاد',
			'slug' => 'takht-foulad',
			'slug_alt' => 'takht-foulad',
			'status' => 'p'
		], [
			'id' => 659,
			'city_id' => 244,
			'name' => 'تیران',
			'slug' => 'tiran',
			'slug_alt' => 'tiran',
			'status' => 'p'
		], [
			'id' => 660,
			'city_id' => 244,
			'name' => 'جابر انصاری',
			'slug' => 'jaber-ansari',
			'slug_alt' => 'jaber-ansari',
			'status' => 'p'
		], [
			'id' => 661,
			'city_id' => 244,
			'name' => 'جاوان بالا',
			'slug' => 'javan-e-bala',
			'slug_alt' => 'javan-e-bala',
			'status' => 'p'
		], [
			'id' => 662,
			'city_id' => 244,
			'name' => 'جاوان پایین',
			'slug' => 'javan-e-paein',
			'slug_alt' => 'javan-e-paein',
			'status' => 'p'
		], [
			'id' => 663,
			'city_id' => 244,
			'name' => 'جروکان',
			'slug' => 'jarvakan',
			'slug_alt' => 'jarvakan',
			'status' => 'p'
		], [
			'id' => 664,
			'city_id' => 244,
			'name' => 'جلفا',
			'slug' => 'jolfa',
			'slug_alt' => 'jolfa',
			'status' => 'p'
		], [
			'id' => 665,
			'city_id' => 244,
			'name' => 'جلوان',
			'slug' => 'jelvan',
			'slug_alt' => 'jelvan',
			'status' => 'p'
		], [
			'id' => 666,
			'city_id' => 244,
			'name' => 'جنیران',
			'slug' => 'janiran',
			'slug_alt' => 'janiran',
			'status' => 'p'
		], [
			'id' => 667,
			'city_id' => 244,
			'name' => 'جوباره',
			'slug' => 'joubareh',
			'slug_alt' => 'joubareh',
			'status' => 'p'
		], [
			'id' => 668,
			'city_id' => 244,
			'name' => 'جوزدان',
			'slug' => 'jowzdan',
			'slug_alt' => 'jowzdan',
			'status' => 'p'
		], [
			'id' => 669,
			'city_id' => 244,
			'name' => 'جی شیر',
			'slug' => 'jey-Shir',
			'slug_alt' => 'jey-Shir',
			'status' => 'p'
		], [
			'id' => 670,
			'city_id' => 244,
			'name' => 'چرخاب',
			'slug' => 'charkhab',
			'slug_alt' => 'charkhab',
			'status' => 'p'
		], [
			'id' => 671,
			'city_id' => 244,
			'name' => 'حسین آباد',
			'slug' => 'hoseinabad',
			'slug_alt' => 'hosein-abad',
			'status' => 'p'
		], [
			'id' => 672,
			'city_id' => 244,
			'name' => 'حصه',
			'slug' => 'hesseh',
			'slug_alt' => 'hesseh',
			'status' => 'p'
		], [
			'id' => 673,
			'city_id' => 244,
			'name' => 'خاتون آباد',
			'slug' => 'khatoonabad',
			'slug_alt' => 'khatoonabad',
			'status' => 'p'
		], [
			'id' => 674,
			'city_id' => 244,
			'name' => 'خانه اصفهان',
			'slug' => 'khaneesfahan',
			'slug_alt' => 'khane-esfahan',
			'status' => 'p'
		], [
			'id' => 675,
			'city_id' => 244,
			'name' => 'خرم',
			'slug' => 'khoram',
			'slug_alt' => 'khoram',
			'status' => 'p'
		], [
			'id' => 676,
			'city_id' => 244,
			'name' => 'خلجا',
			'slug' => 'khalaja',
			'slug_alt' => 'khalaja',
			'status' => 'p'
		], [
			'id' => 677,
			'city_id' => 244,
			'name' => 'خمینی شهر',
			'slug' => 'khomeinishahr',
			'slug_alt' => 'khomeyni-shahr',
			'status' => 'p'
		], [
			'id' => 678,
			'city_id' => 244,
			'name' => 'خواجو',
			'slug' => 'chaharbaghkhajoo',
			'slug_alt' => 'chaharbagh-khajoo',
			'status' => 'p'
		], [
			'id' => 679,
			'city_id' => 244,
			'name' => 'خیادان',
			'slug' => 'khiadan',
			'slug_alt' => 'khiadan',
			'status' => 'p'
		], [
			'id' => 680,
			'city_id' => 244,
			'name' => 'دانشگاه صنعتی اصفهان',
			'slug' => 'isfahan-university-of-technology',
			'slug_alt' => 'isfahan-university-of-technology',
			'status' => 'p'
		], [
			'id' => 681,
			'city_id' => 244,
			'name' => 'دراک',
			'slug' => 'derak',
			'slug_alt' => 'derak',
			'status' => 'p'
		], [
			'id' => 682,
			'city_id' => 244,
			'name' => 'درب سیبه',
			'slug' => 'darb-e-sibeh',
			'slug_alt' => 'darb-e-sibeh',
			'status' => 'p'
		], [
			'id' => 683,
			'city_id' => 244,
			'name' => 'درچه',
			'slug' => 'dorcheh',
			'slug_alt' => 'dorcheh',
			'status' => 'p'
		], [
			'id' => 684,
			'city_id' => 244,
			'name' => 'دستگرد',
			'slug' => 'dastgerd',
			'slug_alt' => 'dastgerd',
			'status' => 'p'
		], [
			'id' => 685,
			'city_id' => 244,
			'name' => 'دستگرد قداره',
			'slug' => 'dastgerd-e-qadaadeh',
			'slug_alt' => 'dastgerd-e-qadaadeh',
			'status' => 'p'
		], [
			'id' => 686,
			'city_id' => 244,
			'name' => 'دستگرده',
			'slug' => 'dastgerdeh',
			'slug_alt' => 'dastgerdeh',
			'status' => 'p'
		], [
			'id' => 687,
			'city_id' => 244,
			'name' => 'دشتستان',
			'slug' => 'dashtestan',
			'slug_alt' => 'dashtestan',
			'status' => 'p'
		], [
			'id' => 688,
			'city_id' => 244,
			'name' => 'دنارت',
			'slug' => 'denart',
			'slug_alt' => 'denart',
			'status' => 'p'
		], [
			'id' => 689,
			'city_id' => 244,
			'name' => 'دوطفلان',
			'slug' => 'doteflan',
			'slug_alt' => 'doteflan',
			'status' => 'p'
		], [
			'id' => 690,
			'city_id' => 244,
			'name' => 'دولت آباد',
			'slug' => 'dolat-abad-isfahan',
			'slug_alt' => 'dolat-abad',
			'status' => 'p'
		], [
			'id' => 691,
			'city_id' => 244,
			'name' => 'دهنو',
			'slug' => 'dehno',
			'slug_alt' => 'dehno',
			'status' => 'p'
		], [
			'id' => 692,
			'city_id' => 244,
			'name' => 'راران',
			'slug' => 'raran',
			'slug_alt' => 'raran',
			'status' => 'p'
		], [
			'id' => 693,
			'city_id' => 244,
			'name' => 'رحیم آباد',
			'slug' => 'rahim-abad',
			'slug_alt' => 'rahim-abad',
			'status' => 'p'
		], [
			'id' => 694,
			'city_id' => 244,
			'name' => 'ردان',
			'slug' => 'radan',
			'slug_alt' => 'radan',
			'status' => 'p'
		], [
			'id' => 695,
			'city_id' => 244,
			'name' => 'رزمندگان',
			'slug' => 'razmandegan',
			'slug_alt' => 'razmandegan',
			'status' => 'p'
		], [
			'id' => 696,
			'city_id' => 244,
			'name' => 'رسالت',
			'slug' => 'resalat-isfahan',
			'slug_alt' => 'resalat',
			'status' => 'p'
		], [
			'id' => 697,
			'city_id' => 244,
			'name' => 'رکن الدوله',
			'slug' => 'roknodowleh',
			'slug_alt' => 'roknodowleh',
			'status' => 'p'
		], [
			'id' => 698,
			'city_id' => 244,
			'name' => 'روشن دشت',
			'slug' => 'roshan-dasht',
			'slug_alt' => 'roshan-dasht',
			'status' => 'p'
		], [
			'id' => 699,
			'city_id' => 244,
			'name' => 'رهنان',
			'slug' => 'rehnan',
			'slug_alt' => 'rehnan',
			'status' => 'p'
		], [
			'id' => 700,
			'city_id' => 244,
			'name' => 'زرین شهر',
			'slug' => 'zarinshahr',
			'slug_alt' => 'zarinshahr',
			'status' => 'p'
		], [
			'id' => 701,
			'city_id' => 244,
			'name' => 'زوان',
			'slug' => 'zavan',
			'slug_alt' => 'zavan',
			'status' => 'p'
		], [
			'id' => 702,
			'city_id' => 244,
			'name' => 'زهران',
			'slug' => 'zahran',
			'slug_alt' => 'zahran',
			'status' => 'p'
		], [
			'id' => 703,
			'city_id' => 244,
			'name' => 'زینبیه',
			'slug' => 'zeynabieh',
			'slug_alt' => 'zeynabiye',
			'status' => 'p'
		], [
			'id' => 704,
			'city_id' => 244,
			'name' => 'سپاهان شهر',
			'slug' => 'sepahanshahr',
			'slug_alt' => 'sepahan-shahr',
			'status' => 'p'
		], [
			'id' => 705,
			'city_id' => 244,
			'name' => 'ستار',
			'slug' => 'sattar',
			'slug_alt' => 'sattar',
			'status' => 'p'
		], [
			'id' => 706,
			'city_id' => 244,
			'name' => 'سجادیه',
			'slug' => 'sajjadieh-isfahan',
			'slug_alt' => 'sajjadieh',
			'status' => 'p'
		], [
			'id' => 707,
			'city_id' => 244,
			'name' => 'سعادت آباد',
			'slug' => 'saadat-abad-isfahan',
			'slug_alt' => 'saadat-abad',
			'status' => 'p'
		], [
			'id' => 708,
			'city_id' => 244,
			'name' => 'سلطان آباد',
			'slug' => 'soltan-abad',
			'slug_alt' => 'soltan-abad',
			'status' => 'p'
		], [
			'id' => 709,
			'city_id' => 244,
			'name' => 'سنجوانمره',
			'slug' => 'sanjavamareh',
			'slug_alt' => 'sanjavamareh',
			'status' => 'p'
		], [
			'id' => 710,
			'city_id' => 244,
			'name' => 'سودان',
			'slug' => 'soodan',
			'slug_alt' => 'soodan',
			'status' => 'p'
		], [
			'id' => 711,
			'city_id' => 244,
			'name' => 'سودان زینبیه',
			'slug' => 'sudan-zeinabiyeh',
			'slug_alt' => 'sudan-zeinabiyeh',
			'status' => 'p'
		], [
			'id' => 712,
			'city_id' => 244,
			'name' => 'سیچان',
			'slug' => 'sichan',
			'slug_alt' => 'sichan',
			'status' => 'p'
		], [
			'id' => 713,
			'city_id' => 244,
			'name' => 'شاهزید',
			'slug' => 'shahzyed',
			'slug_alt' => 'shahzyed',
			'status' => 'p'
		], [
			'id' => 714,
			'city_id' => 244,
			'name' => 'شاهین شهر',
			'slug' => 'shahinshahr',
			'slug_alt' => 'shahin-shahr',
			'status' => 'p'
		], [
			'id' => 715,
			'city_id' => 244,
			'name' => 'شفق',
			'slug' => 'shafagh',
			'slug_alt' => 'shafagh',
			'status' => 'p'
		], [
			'id' => 716,
			'city_id' => 244,
			'name' => 'شهرستان',
			'slug' => 'shahrestan',
			'slug_alt' => 'shahrestan',
			'status' => 'p'
		], [
			'id' => 717,
			'city_id' => 244,
			'name' => 'شهرضا',
			'slug' => 'shahreza',
			'slug_alt' => 'shahreza',
			'status' => 'p'
		], [
			'id' => 718,
			'city_id' => 244,
			'name' => 'شهرک الهیه',
			'slug' => 'shahrak-elahiyeh',
			'slug_alt' => 'shahrak-elahiyeh',
			'status' => 'p'
		], [
			'id' => 719,
			'city_id' => 244,
			'name' => 'شهرک امام حسین',
			'slug' => 'shahrak-imam-hossein-isfahan',
			'slug_alt' => 'shahrak-imam-hossein',
			'status' => 'p'
		], [
			'id' => 720,
			'city_id' => 244,
			'name' => 'شهرک زاینده رود',
			'slug' => 'shahrak-zayandeh',
			'slug_alt' => 'shahrak-zayandeh',
			'status' => 'p'
		], [
			'id' => 721,
			'city_id' => 244,
			'name' => 'شهرک شهید منتظری',
			'slug' => 'shahrak-shahid-montazeri',
			'slug_alt' => 'shahrak-shahid-montazeri',
			'status' => 'p'
		], [
			'id' => 722,
			'city_id' => 244,
			'name' => 'شهرک فرهنگیان',
			'slug' => 'farhangiyan-town',
			'slug_alt' => 'farhangiyan-town',
			'status' => 'p'
		], [
			'id' => 723,
			'city_id' => 244,
			'name' => 'شهرک کاوه',
			'slug' => 'shahrak-kaveh',
			'slug_alt' => 'shahrak-kaveh',
			'status' => 'p'
		], [
			'id' => 724,
			'city_id' => 244,
			'name' => 'شهرک کوثر',
			'slug' => 'shahrak-kowsar',
			'slug_alt' => 'shahrak-kowsar',
			'status' => 'p'
		], [
			'id' => 725,
			'city_id' => 244,
			'name' => 'شهرک مهدیه',
			'slug' => 'shahrak-mahdieh',
			'slug_alt' => 'shahrak-mahdieh',
			'status' => 'p'
		], [
			'id' => 726,
			'city_id' => 244,
			'name' => 'شهرک میلاد',
			'slug' => 'shahrak-milad',
			'slug_alt' => 'shahrak-milad',
			'status' => 'p'
		], [
			'id' => 727,
			'city_id' => 244,
			'name' => 'شهرک ولیعصر',
			'slug' => 'shahrak-valiasr-isfahan',
			'slug_alt' => 'shahrak-valiasr',
			'status' => 'p'
		], [
			'id' => 728,
			'city_id' => 244,
			'name' => 'شهرک ولی عصر',
			'slug' => 'valiasr-town',
			'slug_alt' => 'valiasr-town',
			'status' => 'p'
		], [
			'id' => 729,
			'city_id' => 244,
			'name' => 'شهریار',
			'slug' => 'shahriyar-isfahan',
			'slug_alt' => 'shahriyar',
			'status' => 'p'
		], [
			'id' => 730,
			'city_id' => 244,
			'name' => 'شهشهان',
			'slug' => 'shahshahan',
			'slug_alt' => 'shahshahan',
			'status' => 'p'
		], [
			'id' => 731,
			'city_id' => 244,
			'name' => 'شهید رجائی',
			'slug' => 'shahid-rajaee',
			'slug_alt' => 'shahid-rajaee',
			'status' => 'p'
		], [
			'id' => 732,
			'city_id' => 244,
			'name' => 'شهیش آباد',
			'slug' => 'shahishabad',
			'slug_alt' => 'shahishabad',
			'status' => 'p'
		], [
			'id' => 733,
			'city_id' => 244,
			'name' => 'شیخ صدوق',
			'slug' => 'sheykh-sadough',
			'slug_alt' => 'sheykh-sadough',
			'status' => 'p'
		], [
			'id' => 734,
			'city_id' => 244,
			'name' => 'شیخ یوسف',
			'slug' => 'sheykh-yousef',
			'slug_alt' => 'sheykh-yousef',
			'status' => 'p'
		], [
			'id' => 735,
			'city_id' => 244,
			'name' => 'صدف',
			'slug' => 'sadaf-isfahan',
			'slug_alt' => 'sadaf',
			'status' => 'p'
		], [
			'id' => 736,
			'city_id' => 244,
			'name' => 'صفه',
			'slug' => 'soffeh',
			'slug_alt' => 'soffeh',
			'status' => 'p'
		], [
			'id' => 737,
			'city_id' => 244,
			'name' => 'طامه',
			'slug' => 'tameh',
			'slug_alt' => 'tameh',
			'status' => 'p'
		], [
			'id' => 738,
			'city_id' => 244,
			'name' => 'طوقچی',
			'slug' => 'toghchi',
			'slug_alt' => 'toghchi',
			'status' => 'p'
		], [
			'id' => 739,
			'city_id' => 244,
			'name' => 'عاشق آباد',
			'slug' => 'ashegh-abad',
			'slug_alt' => 'ashegh-abad',
			'status' => 'p'
		], [
			'id' => 740,
			'city_id' => 244,
			'name' => 'عباس آباد',
			'slug' => 'abbasabad',
			'slug_alt' => 'abbas-abad-isfahan',
			'status' => 'p'
		], [
			'id' => 741,
			'city_id' => 244,
			'name' => 'عسگریه',
			'slug' => 'asgariyeh-isfahan',
			'slug_alt' => 'asgariyeh',
			'status' => 'p'
		], [
			'id' => 742,
			'city_id' => 244,
			'name' => 'عقیق',
			'slug' => 'aqiq',
			'slug_alt' => 'aqiq',
			'status' => 'p'
		], [
			'id' => 743,
			'city_id' => 244,
			'name' => 'عمان سامانی',
			'slug' => 'oman-samani',
			'slug_alt' => 'oman-samani',
			'status' => 'p'
		], [
			'id' => 744,
			'city_id' => 244,
			'name' => 'فتح آباد',
			'slug' => 'fath-abad',
			'slug_alt' => 'fath-abad',
			'status' => 'p'
		], [
			'id' => 745,
			'city_id' => 244,
			'name' => 'فردوان',
			'slug' => 'fardovan',
			'slug_alt' => 'fardovan',
			'status' => 'p'
		], [
			'id' => 746,
			'city_id' => 244,
			'name' => 'فردوس',
			'slug' => 'ferdos',
			'slug_alt' => 'ferdos',
			'status' => 'p'
		], [
			'id' => 747,
			'city_id' => 244,
			'name' => 'فروردین',
			'slug' => 'farvardin',
			'slug_alt' => 'farvardin',
			'status' => 'p'
		], [
			'id' => 748,
			'city_id' => 244,
			'name' => 'فرهنگ',
			'slug' => 'farhang-isfahan',
			'slug_alt' => 'farhang',
			'status' => 'p'
		], [
			'id' => 749,
			'city_id' => 244,
			'name' => 'فرهنگیان',
			'slug' => 'farhangian-isfahan',
			'slug_alt' => 'farhangian',
			'status' => 'p'
		], [
			'id' => 750,
			'city_id' => 244,
			'name' => 'فولادشهر',
			'slug' => 'fooladshahr',
			'slug_alt' => 'fooladshahr',
			'status' => 'p'
		], [
			'id' => 751,
			'city_id' => 244,
			'name' => 'فیزادان',
			'slug' => 'fizadan',
			'slug_alt' => 'fizadan',
			'status' => 'p'
		], [
			'id' => 752,
			'city_id' => 244,
			'name' => 'قائمیه',
			'slug' => 'ghaemiyeh',
			'slug_alt' => 'ghaemiyeh',
			'status' => 'p'
		], [
			'id' => 753,
			'city_id' => 244,
			'name' => 'قلعه برتیانچی',
			'slug' => 'ghale-bertianchi',
			'slug_alt' => 'ghale-bertianchi',
			'status' => 'p'
		], [
			'id' => 754,
			'city_id' => 244,
			'name' => 'قلعه طبره',
			'slug' => 'ghale-tabre',
			'slug_alt' => 'ghale-tabre',
			'status' => 'p'
		], [
			'id' => 755,
			'city_id' => 244,
			'name' => 'قلعه نو',
			'slug' => 'ghale-nou',
			'slug_alt' => 'ghale-nou',
			'status' => 'p'
		], [
			'id' => 756,
			'city_id' => 244,
			'name' => 'کارلادان',
			'slug' => 'monarjonban',
			'slug_alt' => 'monarjonban',
			'status' => 'p'
		], [
			'id' => 757,
			'city_id' => 244,
			'name' => 'کردآباد',
			'slug' => 'kerdabad',
			'slug_alt' => 'kerdabad',
			'status' => 'p'
		], [
			'id' => 758,
			'city_id' => 244,
			'name' => 'کساره',
			'slug' => 'kesare',
			'slug_alt' => 'kesare',
			'status' => 'p'
		], [
			'id' => 759,
			'city_id' => 244,
			'name' => 'کشاورزی',
			'slug' => 'keshavarzi',
			'slug_alt' => 'keshavarzi',
			'status' => 'p'
		], [
			'id' => 760,
			'city_id' => 244,
			'name' => 'کلمان',
			'slug' => 'kalman',
			'slug_alt' => 'kalman',
			'status' => 'p'
		], [
			'id' => 761,
			'city_id' => 244,
			'name' => 'کلمه خوران',
			'slug' => 'kalmh-khvaran',
			'slug_alt' => 'kalmh-khvaran',
			'status' => 'p'
		], [
			'id' => 762,
			'city_id' => 244,
			'name' => 'کنگاز',
			'slug' => 'kangaz',
			'slug_alt' => 'kangaz',
			'status' => 'p'
		], [
			'id' => 763,
			'city_id' => 244,
			'name' => 'کوجان',
			'slug' => 'kojan',
			'slug_alt' => 'kojan',
			'status' => 'p'
		], [
			'id' => 764,
			'city_id' => 244,
			'name' => 'کوله پارچه',
			'slug' => 'kouleh-parcheh',
			'slug_alt' => 'kouleh-parcheh',
			'status' => 'p'
		], [
			'id' => 765,
			'city_id' => 244,
			'name' => 'کوی امام',
			'slug' => 'kuy-emam',
			'slug_alt' => 'kuy-emam',
			'status' => 'p'
		], [
			'id' => 766,
			'city_id' => 244,
			'name' => 'کوی امام جعفر صادق',
			'slug' => 'emam-jafar-sadegh-town',
			'slug_alt' => 'emam-jafar-sadegh-town',
			'status' => 'p'
		], [
			'id' => 767,
			'city_id' => 244,
			'name' => 'کوی سپاهان',
			'slug' => 'sepahan-lane',
			'slug_alt' => 'sepahan-lane',
			'status' => 'p'
		], [
			'id' => 768,
			'city_id' => 244,
			'name' => 'کوی شهید کشوری',
			'slug' => 'kuy-shahid-keshvari',
			'slug_alt' => 'kuy-shahid-keshvari',
			'status' => 'p'
		], [
			'id' => 769,
			'city_id' => 244,
			'name' => 'کوی گلزار',
			'slug' => 'kuy-golzar',
			'slug_alt' => 'kuy-golzar',
			'status' => 'p'
		], [
			'id' => 770,
			'city_id' => 244,
			'name' => 'کیان',
			'slug' => 'kian',
			'slug_alt' => 'kian',
			'status' => 'p'
		], [
			'id' => 771,
			'city_id' => 244,
			'name' => 'گبر آباد',
			'slug' => 'gabr-abad',
			'slug_alt' => 'gabr-abad',
			'status' => 'p'
		], [
			'id' => 772,
			'city_id' => 244,
			'name' => 'گز',
			'slug' => 'gaz',
			'slug_alt' => 'gaz',
			'status' => 'p'
		], [
			'id' => 773,
			'city_id' => 244,
			'name' => 'گلبهار',
			'slug' => 'golbahar-isfahan',
			'slug_alt' => 'golbahar',
			'status' => 'p'
		], [
			'id' => 774,
			'city_id' => 244,
			'name' => 'گلزار',
			'slug' => 'golzar-isfahan',
			'slug_alt' => 'golzar',
			'status' => 'p'
		], [
			'id' => 775,
			'city_id' => 244,
			'name' => 'گلستان',
			'slug' => 'golestan-isfahan',
			'slug_alt' => 'golestan',
			'status' => 'p'
		], [
			'id' => 776,
			'city_id' => 244,
			'name' => 'گل محمدی',
			'slug' => 'golmohammadi',
			'slug_alt' => 'golmohammadi',
			'status' => 'p'
		], [
			'id' => 777,
			'city_id' => 244,
			'name' => 'گورت',
			'slug' => 'gavart',
			'slug_alt' => 'gavart',
			'status' => 'p'
		], [
			'id' => 778,
			'city_id' => 244,
			'name' => 'گورتان',
			'slug' => 'gurtan',
			'slug_alt' => 'gurtan',
			'status' => 'p'
		], [
			'id' => 779,
			'city_id' => 244,
			'name' => 'لادان',
			'slug' => 'ladan-isfahan',
			'slug_alt' => 'ladan',
			'status' => 'p'
		], [
			'id' => 780,
			'city_id' => 244,
			'name' => 'لاله',
			'slug' => 'lale',
			'slug_alt' => 'lale',
			'status' => 'p'
		], [
			'id' => 781,
			'city_id' => 244,
			'name' => 'لمجیر',
			'slug' => 'lemjir',
			'slug_alt' => 'lemjir',
			'status' => 'p'
		], [
			'id' => 782,
			'city_id' => 244,
			'name' => 'لنبان',
			'slug' => 'lonban',
			'slug_alt' => 'lonban',
			'status' => 'p'
		], [
			'id' => 783,
			'city_id' => 244,
			'name' => 'مارچین',
			'slug' => 'marchin',
			'slug_alt' => 'marchin',
			'status' => 'p'
		], [
			'id' => 784,
			'city_id' => 244,
			'name' => 'مارنان',
			'slug' => 'marnan',
			'slug_alt' => 'marnan',
			'status' => 'p'
		], [
			'id' => 785,
			'city_id' => 244,
			'name' => 'مبارکه',
			'slug' => 'mobarake',
			'slug_alt' => 'mobarakeh',
			'status' => 'p'
		], [
			'id' => 786,
			'city_id' => 244,
			'name' => 'محله سفلی',
			'slug' => 'mahaleh-sofla',
			'slug_alt' => 'mahaleh-sofla',
			'status' => 'p'
		], [
			'id' => 787,
			'city_id' => 244,
			'name' => 'محله نو',
			'slug' => 'mahale-now',
			'slug_alt' => 'mahale-now',
			'status' => 'p'
		], [
			'id' => 788,
			'city_id' => 244,
			'name' => 'محمدآباد',
			'slug' => 'mohammad-abad',
			'slug_alt' => 'mohammad-abad',
			'status' => 'p'
		], [
			'id' => 789,
			'city_id' => 244,
			'name' => 'محمد طاهر',
			'slug' => 'mohammad-taher',
			'slug_alt' => 'mohammad-taher',
			'status' => 'p'
		], [
			'id' => 790,
			'city_id' => 244,
			'name' => 'محمودآباد',
			'slug' => 'mahmud-abad',
			'slug_alt' => 'mahmud-abad',
			'status' => 'p'
		], [
			'id' => 791,
			'city_id' => 244,
			'name' => 'محمودیه',
			'slug' => 'mahmoodiyeh-isfahan',
			'slug_alt' => 'mahmoodiyeh',
			'status' => 'p'
		], [
			'id' => 792,
			'city_id' => 244,
			'name' => 'مدرس',
			'slug' => 'modarres-isfahan',
			'slug_alt' => 'modarres',
			'status' => 'p'
		], [
			'id' => 793,
			'city_id' => 244,
			'name' => 'مرداویج',
			'slug' => 'mardavich',
			'slug_alt' => 'mardavij',
			'status' => 'p'
		], [
			'id' => 794,
			'city_id' => 244,
			'name' => 'مشتاق',
			'slug' => 'moshtaghsevvom',
			'slug_alt' => '3nd-moshtagh',
			'status' => 'p'
		], [
			'id' => 795,
			'city_id' => 244,
			'name' => 'مفتح',
			'slug' => 'mofatteh',
			'slug_alt' => 'mofatteh',
			'status' => 'p'
		], [
			'id' => 796,
			'city_id' => 244,
			'name' => 'ملک',
			'slug' => 'malek',
			'slug_alt' => 'malek',
			'status' => 'p'
		], [
			'id' => 797,
			'city_id' => 244,
			'name' => 'ملک شهر',
			'slug' => 'malekshahr',
			'slug_alt' => 'malek-shahr',
			'status' => 'p'
		], [
			'id' => 798,
			'city_id' => 244,
			'name' => 'مهرآباد',
			'slug' => 'mehr-abad',
			'slug_alt' => 'mehr-abad',
			'status' => 'p'
		], [
			'id' => 799,
			'city_id' => 244,
			'name' => 'میرعماد',
			'slug' => 'miremad',
			'slug_alt' => 'miremad',
			'status' => 'p'
		], [
			'id' => 800,
			'city_id' => 244,
			'name' => 'نازبند',
			'slug' => 'nazband',
			'slug_alt' => 'nazband',
			'status' => 'p'
		], [
			'id' => 801,
			'city_id' => 244,
			'name' => 'ناژوان',
			'slug' => 'nazhvan',
			'slug_alt' => 'nazhvan',
			'status' => 'p'
		], [
			'id' => 802,
			'city_id' => 244,
			'name' => 'ناصرخسرو',
			'slug' => 'naser-khosro',
			'slug_alt' => 'naser-khosro',
			'status' => 'p'
		], [
			'id' => 803,
			'city_id' => 244,
			'name' => 'نصرآباد',
			'slug' => 'nasr-abad-isfahan',
			'slug_alt' => 'nasr-abad',
			'status' => 'p'
		], [
			'id' => 804,
			'city_id' => 244,
			'name' => 'نقش جهان',
			'slug' => 'naqshe-jahan',
			'slug_alt' => 'naqshe-jahan',
			'status' => 'p'
		], [
			'id' => 805,
			'city_id' => 244,
			'name' => 'نگارستان',
			'slug' => 'negarestan',
			'slug_alt' => 'negarestan',
			'status' => 'p'
		], [
			'id' => 806,
			'city_id' => 244,
			'name' => 'نورباران',
			'slug' => 'nourbaran',
			'slug_alt' => 'nourbaran',
			'status' => 'p'
		], [
			'id' => 807,
			'city_id' => 244,
			'name' => 'وحید',
			'slug' => 'vahid-isfahan',
			'slug_alt' => 'vahid',
			'status' => 'p'
		], [
			'id' => 808,
			'city_id' => 244,
			'name' => 'ولدان',
			'slug' => 'veldan',
			'slug_alt' => 'veldan',
			'status' => 'p'
		], [
			'id' => 809,
			'city_id' => 244,
			'name' => 'هشت بهشت',
			'slug' => 'hashtbehesht',
			'slug_alt' => 'hasht-behesht',
			'status' => 'p'
		], [
			'id' => 810,
			'city_id' => 244,
			'name' => 'هفتون',
			'slug' => 'haftoon',
			'slug_alt' => 'haftoon',
			'status' => 'p'
		], [
			'id' => 811,
			'city_id' => 244,
			'name' => 'همت آباد',
			'slug' => 'hemat-abad',
			'slug_alt' => 'hemat-abad',
			'status' => 'p'
		], [
			'id' => 812,
			'city_id' => 244,
			'name' => 'همدانیان',
			'slug' => 'hamedaniyan',
			'slug_alt' => 'hamedaniyan',
			'status' => 'p'
		], [
			'id' => 813,
			'city_id' => 244,
			'name' => 'هیستان',
			'slug' => 'histan',
			'slug_alt' => 'histan',
			'status' => 'p'
		], [
			'id' => 814,
			'city_id' => 244,
			'name' => 'یزد آباد',
			'slug' => 'yazd-abad',
			'slug_alt' => 'yazd-abad',
			'status' => 'p'
		], [
			'id' => 815,
			'city_id' => 72,
			'name' => 'آب جوار',
			'slug' => 'abjavar',
			'slug_alt' => 'abjavar',
			'status' => 'p'
		], [
			'id' => 816,
			'city_id' => 72,
			'name' => 'آبیاری',
			'slug' => 'abyari',
			'slug_alt' => 'abyari',
			'status' => 'p'
		], [
			'id' => 817,
			'city_id' => 72,
			'name' => 'آرامستان دارالرحمه',
			'slug' => 'shiraz-cemetery',
			'slug_alt' => 'shiraz-cemetery',
			'status' => 'p'
		], [
			'id' => 818,
			'city_id' => 72,
			'name' => 'ابونصر',
			'slug' => 'abunasr',
			'slug_alt' => 'abunasr',
			'status' => 'p'
		], [
			'id' => 819,
			'city_id' => 72,
			'name' => 'ابیوردی',
			'slug' => 'abiverdi',
			'slug_alt' => 'abiverdi',
			'status' => 'p'
		], [
			'id' => 820,
			'city_id' => 72,
			'name' => 'احمدآباد',
			'slug' => 'ahmad-abad',
			'slug_alt' => 'ahmad-abad',
			'status' => 'p'
		], [
			'id' => 821,
			'city_id' => 72,
			'name' => 'احمدی',
			'slug' => 'ahmadi',
			'slug_alt' => 'ahmadi',
			'status' => 'p'
		], [
			'id' => 822,
			'city_id' => 72,
			'name' => 'ارم',
			'slug' => 'eram-shiraz',
			'slug_alt' => 'eram-shiraz',
			'status' => 'p'
		], [
			'id' => 823,
			'city_id' => 72,
			'name' => 'اسحاق بیگ',
			'slug' => 'eshagh-beyg',
			'slug_alt' => 'eshagh-beyg',
			'status' => 'p'
		], [
			'id' => 824,
			'city_id' => 72,
			'name' => 'اصلاح نژاد',
			'slug' => 'eslahnejad',
			'slug_alt' => 'eslahnejad',
			'status' => 'p'
		], [
			'id' => 825,
			'city_id' => 72,
			'name' => 'اطلسی',
			'slug' => 'atlasi',
			'slug_alt' => 'atlasi',
			'status' => 'p'
		], [
			'id' => 826,
			'city_id' => 72,
			'name' => 'امام حسین',
			'slug' => 'emam-hosein',
			'slug_alt' => 'emam-hosein',
			'status' => 'p'
		], [
			'id' => 827,
			'city_id' => 72,
			'name' => 'بازار',
			'slug' => 'bazaar-shiraz',
			'slug_alt' => 'bazaar',
			'status' => 'p'
		], [
			'id' => 828,
			'city_id' => 72,
			'name' => 'باغ تخت',
			'slug' => 'bagh-e-takht',
			'slug_alt' => 'bagh-e-takht',
			'status' => 'p'
		], [
			'id' => 829,
			'city_id' => 72,
			'name' => 'بالا کفت',
			'slug' => 'bala-kaft',
			'slug_alt' => 'bala-kaft',
			'status' => 'p'
		], [
			'id' => 830,
			'city_id' => 72,
			'name' => 'بریجستون',
			'slug' => 'berijestoon',
			'slug_alt' => 'berijestoon',
			'status' => 'p'
		], [
			'id' => 831,
			'city_id' => 72,
			'name' => 'بعثت',
			'slug' => 'besat',
			'slug_alt' => 'besat',
			'status' => 'p'
		], [
			'id' => 832,
			'city_id' => 72,
			'name' => 'بنکداران',
			'slug' => 'bonakdaran',
			'slug_alt' => 'bonakdaran',
			'status' => 'p'
		], [
			'id' => 833,
			'city_id' => 72,
			'name' => 'پارک آزادی',
			'slug' => 'azadisq',
			'slug_alt' => 'azaadi',
			'status' => 'p'
		], [
			'id' => 834,
			'city_id' => 72,
		'name' => 'پانصد دستگاه (بلوار رحمت)',
			'slug' => 'rahmatblvd',
			'slug_alt' => 'rahmat-boulevard',
			'status' => 'p'
		], [
			'id' => 835,
			'city_id' => 72,
			'name' => 'پای کتا',
			'slug' => 'pay-kata',
			'slug_alt' => 'pay-kata',
			'status' => 'p'
		], [
			'id' => 836,
			'city_id' => 72,
			'name' => 'پردیس ارم',
			'slug' => 'pardis-of-eram',
			'slug_alt' => 'pardis-of-eram',
			'status' => 'p'
		], [
			'id' => 837,
			'city_id' => 72,
			'name' => 'پودنک',
			'slug' => 'pdonak',
			'slug_alt' => 'pdonak',
			'status' => 'p'
		], [
			'id' => 838,
			'city_id' => 72,
			'name' => 'تاچارا',
			'slug' => 'tachara',
			'slug_alt' => 'tachara',
			'status' => 'p'
		], [
			'id' => 839,
			'city_id' => 72,
			'name' => 'تپه تلویزیون',
			'slug' => 'tappeh-telviziyoun',
			'slug_alt' => 'tappeh-telviziyoun',
			'status' => 'p'
		], [
			'id' => 840,
			'city_id' => 72,
			'name' => 'تحولی',
			'slug' => 'tahavoli',
			'slug_alt' => 'tahavoli',
			'status' => 'p'
		], [
			'id' => 841,
			'city_id' => 72,
			'name' => 'ترکان',
			'slug' => 'torkan',
			'slug_alt' => 'torkan',
			'status' => 'p'
		], [
			'id' => 842,
			'city_id' => 72,
			'name' => 'ترمینال باربری',
			'slug' => 'barbari-terminal',
			'slug_alt' => 'barbari-terminal',
			'status' => 'p'
		], [
			'id' => 843,
			'city_id' => 72,
			'name' => 'تلخ داش',
			'slug' => 'talkh-e-dash',
			'slug_alt' => 'talkh-e-dash',
			'status' => 'p'
		], [
			'id' => 844,
			'city_id' => 72,
			'name' => 'تل حسین آباد',
			'slug' => 'tal-e-hosseinabad',
			'slug_alt' => 'tal-e-hosseinabad',
			'status' => 'p'
		], [
			'id' => 845,
			'city_id' => 72,
			'name' => 'تندگویان',
			'slug' => 'tondgooyan',
			'slug_alt' => 'tondgooyan',
			'status' => 'p'
		], [
			'id' => 846,
			'city_id' => 72,
			'name' => 'جانبازان',
			'slug' => 'janbazan',
			'slug_alt' => 'janbazan',
			'status' => 'p'
		], [
			'id' => 847,
			'city_id' => 72,
			'name' => 'جمهوری',
			'slug' => 'jomhouriblvd',
			'slug_alt' => 'jomhoori',
			'status' => 'p'
		], [
			'id' => 848,
			'city_id' => 72,
			'name' => 'جوادیه',
			'slug' => 'javadiyeh-shiraz',
			'slug_alt' => 'javadiyeh',
			'status' => 'p'
		], [
			'id' => 849,
			'city_id' => 72,
			'name' => 'چغا',
			'slug' => 'chogha',
			'slug_alt' => 'chogha',
			'status' => 'p'
		], [
			'id' => 850,
			'city_id' => 72,
			'name' => 'چنچنه',
			'slug' => 'chencheneh',
			'slug_alt' => 'chencheneh',
			'status' => 'p'
		], [
			'id' => 851,
			'city_id' => 72,
			'name' => 'چو گیاه',
			'slug' => 'chogiah',
			'slug_alt' => 'chogiah',
			'status' => 'p'
		], [
			'id' => 852,
			'city_id' => 72,
			'name' => 'حافظیه',
			'slug' => 'hafeziyeh',
			'slug_alt' => 'hafeziyeh',
			'status' => 'p'
		], [
			'id' => 853,
			'city_id' => 72,
			'name' => 'حسین آباد',
			'slug' => 'hossein-abad',
			'slug_alt' => 'hossein-abad',
			'status' => 'p'
		], [
			'id' => 854,
			'city_id' => 72,
			'name' => 'خلدبرین',
			'slug' => 'kholbarin',
			'slug_alt' => 'kholde-barin',
			'status' => 'p'
		], [
			'id' => 855,
			'city_id' => 72,
			'name' => 'خلیلی',
			'slug' => 'khalili',
			'slug_alt' => 'khalili',
			'status' => 'p'
		], [
			'id' => 856,
			'city_id' => 72,
			'name' => 'دانشگاه شهید باهنر',
			'slug' => 'shahid-bahonar-university',
			'slug_alt' => 'shahid-bahonar-university',
			'status' => 'p'
		], [
			'id' => 857,
			'city_id' => 72,
			'name' => 'دباغ خانه',
			'slug' => 'dabbagh-khaneh',
			'slug_alt' => 'dabbagh-khaneh',
			'status' => 'p'
		], [
			'id' => 858,
			'city_id' => 72,
			'name' => 'درکی',
			'slug' => 'derki',
			'slug_alt' => 'derki',
			'status' => 'p'
		], [
			'id' => 859,
			'city_id' => 72,
			'name' => 'دروازه اصفهان',
			'slug' => 'darvazeh-isfahan',
			'slug_alt' => 'darvazeh',
			'status' => 'p'
		], [
			'id' => 860,
			'city_id' => 72,
			'name' => 'دروازه کازرون',
			'slug' => 'darvazeh-kazeroon',
			'slug_alt' => 'darvazeh-kazeroon',
			'status' => 'p'
		], [
			'id' => 861,
			'city_id' => 72,
			'name' => 'دست خضر',
			'slug' => 'dastkhezr',
			'slug_alt' => 'dastkhezr',
			'status' => 'p'
		], [
			'id' => 862,
			'city_id' => 72,
			'name' => 'دشت چنار',
			'slug' => 'dasht-chenaran',
			'slug_alt' => 'dasht-chenaran',
			'status' => 'p'
		], [
			'id' => 863,
			'city_id' => 72,
			'name' => 'دوکوهک',
			'slug' => 'dokuhak',
			'slug_alt' => 'dokuhak',
			'status' => 'p'
		], [
			'id' => 864,
			'city_id' => 72,
			'name' => 'ده پیاله',
			'slug' => 'deh-pialeh',
			'slug_alt' => 'deh-pialeh',
			'status' => 'p'
		], [
			'id' => 865,
			'city_id' => 72,
			'name' => 'دینکان',
			'slug' => 'dinakan',
			'slug_alt' => 'dinakan',
			'status' => 'p'
		], [
			'id' => 866,
			'city_id' => 72,
			'name' => 'رحمت آباد',
			'slug' => 'rahmat-abad',
			'slug_alt' => 'rahmat-abad',
			'status' => 'p'
		], [
			'id' => 867,
			'city_id' => 72,
			'name' => 'رضوان',
			'slug' => 'rezvan',
			'slug_alt' => 'rezvan',
			'status' => 'p'
		], [
			'id' => 868,
			'city_id' => 72,
			'name' => 'رکن آباد',
			'slug' => 'shahrakeroknabad',
			'slug_alt' => 'shahrak-rokn-abad',
			'status' => 'p'
		], [
			'id' => 869,
			'city_id' => 72,
			'name' => 'ریشمک',
			'slug' => 'rishmak',
			'slug_alt' => 'rishmak',
			'status' => 'p'
		], [
			'id' => 870,
			'city_id' => 72,
			'name' => 'زرگری',
			'slug' => 'zargari',
			'slug_alt' => 'zargari',
			'status' => 'p'
		], [
			'id' => 871,
			'city_id' => 72,
			'name' => 'زرهی',
			'slug' => 'zerehi',
			'slug_alt' => 'zerehi',
			'status' => 'p'
		], [
			'id' => 872,
			'city_id' => 72,
			'name' => 'زند',
			'slug' => 'zand',
			'slug_alt' => 'zand',
			'status' => 'p'
		], [
			'id' => 873,
			'city_id' => 72,
			'name' => 'زیباشهر',
			'slug' => 'zibashahr',
			'slug_alt' => 'ziba-shahr',
			'status' => 'p'
		], [
			'id' => 874,
			'city_id' => 72,
			'name' => 'سامان',
			'slug' => 'saman',
			'slug_alt' => 'saman',
			'status' => 'p'
		], [
			'id' => 875,
			'city_id' => 72,
			'name' => 'سایت اداری',
			'slug' => 'sait-edari',
			'slug_alt' => 'sait-edari',
			'status' => 'p'
		], [
			'id' => 876,
			'city_id' => 72,
			'name' => 'ستارخان',
			'slug' => 'sattarkhan-shiraz',
			'slug_alt' => 'sattar-khan',
			'status' => 'p'
		], [
			'id' => 877,
			'city_id' => 72,
		'name' => 'سجاد (بنی هاشم)',
			'slug' => 'banihashemi',
			'slug_alt' => 'bani-hashemi',
			'status' => 'p'
		], [
			'id' => 878,
			'city_id' => 72,
			'name' => 'سر باغ',
			'slug' => 'sar-bagh',
			'slug_alt' => 'sar-bagh',
			'status' => 'p'
		], [
			'id' => 879,
			'city_id' => 72,
			'name' => 'سعدیه',
			'slug' => 'saadiyeh',
			'slug_alt' => 'saadiyeh',
			'status' => 'p'
		], [
			'id' => 880,
			'city_id' => 72,
			'name' => 'سهل آباد',
			'slug' => 'sahl-abad',
			'slug_alt' => 'sahl-abad',
			'status' => 'p'
		], [
			'id' => 881,
			'city_id' => 72,
			'name' => 'سیلو',
			'slug' => 'siloo',
			'slug_alt' => 'siloo',
			'status' => 'p'
		], [
			'id' => 882,
			'city_id' => 72,
			'name' => 'سینما سعدی',
			'slug' => 'sadicinema',
			'slug_alt' => 'saadi-cinema',
			'status' => 'p'
		], [
			'id' => 883,
			'city_id' => 72,
			'name' => 'شاه قلی بیگی',
			'slug' => 'shah-gholi-beigi',
			'slug_alt' => 'shah-gholi-beigi',
			'status' => 'p'
		], [
			'id' => 884,
			'city_id' => 72,
			'name' => 'شریف آباد',
			'slug' => 'sharif-abad',
			'slug_alt' => 'sharif-abad',
			'status' => 'p'
		], [
			'id' => 885,
			'city_id' => 72,
			'name' => 'شهر صدرا',
			'slug' => 'sadraphase1',
			'slug_alt' => 'sadra-phase2',
			'status' => 'p'
		], [
			'id' => 886,
			'city_id' => 72,
			'name' => 'شهرک آرین',
			'slug' => 'arian-town',
			'slug_alt' => 'arian-town',
			'status' => 'p'
		], [
			'id' => 887,
			'city_id' => 72,
			'name' => 'شهرک امام حسین',
			'slug' => 'shahrak-imam-hossein',
			'slug_alt' => 'shahrak-imam-hossein',
			'status' => 'p'
		], [
			'id' => 888,
			'city_id' => 72,
		'name' => 'شهرک امام رضا (فرگاز)',
			'slug' => 'fergaz',
			'slug_alt' => 'fargaz',
			'status' => 'p'
		], [
			'id' => 889,
			'city_id' => 72,
			'name' => 'شهرک امیر کبیر',
			'slug' => 'amirkabirblvd',
			'slug_alt' => 'amir-kabir',
			'status' => 'p'
		], [
			'id' => 890,
			'city_id' => 72,
			'name' => 'شهرک ایثار',
			'slug' => 'shahrak-isar',
			'slug_alt' => 'shahrak-isar',
			'status' => 'p'
		], [
			'id' => 891,
			'city_id' => 72,
			'name' => 'شهرک باهنر',
			'slug' => 'shahrak-bahonar',
			'slug_alt' => 'shahrak-bahonar',
			'status' => 'p'
		], [
			'id' => 892,
			'city_id' => 72,
			'name' => 'شهرک برق',
			'slug' => 'shahrak-bargh',
			'slug_alt' => 'shahrak-bargh',
			'status' => 'p'
		], [
			'id' => 893,
			'city_id' => 72,
			'name' => 'شهرک بزین',
			'slug' => 'bezin-town',
			'slug_alt' => 'bezin-town',
			'status' => 'p'
		], [
			'id' => 894,
			'city_id' => 72,
			'name' => 'شهرک بوتان',
			'slug' => 'shahrak-bootan',
			'slug_alt' => 'shahrak-bootan',
			'status' => 'p'
		], [
			'id' => 895,
			'city_id' => 72,
			'name' => 'شهرک پردیس',
			'slug' => 'pardis-town',
			'slug_alt' => 'pardis-town',
			'status' => 'p'
		], [
			'id' => 896,
			'city_id' => 72,
			'name' => 'شهرک پرواز',
			'slug' => 'parvaztown',
			'slug_alt' => 'shahrak-parvaaz',
			'status' => 'p'
		], [
			'id' => 897,
			'city_id' => 72,
			'name' => 'شهرک جماران',
			'slug' => 'jamaran-shiraz',
			'slug_alt' => 'jamaran',
			'status' => 'p'
		], [
			'id' => 898,
			'city_id' => 72,
			'name' => 'شهرک حجت آباد',
			'slug' => 'hojat-abad',
			'slug_alt' => 'hojat-abad',
			'status' => 'p'
		], [
			'id' => 899,
			'city_id' => 72,
			'name' => 'شهرک دارائی',
			'slug' => 'shahrak-daraie',
			'slug_alt' => 'shahrak-daraie',
			'status' => 'p'
		], [
			'id' => 900,
			'city_id' => 72,
			'name' => 'شهرک سجادیه',
			'slug' => 'sajjadieh',
			'slug_alt' => 'sajjadieh',
			'status' => 'p'
		], [
			'id' => 901,
			'city_id' => 72,
			'name' => 'شهرک سراج',
			'slug' => 'seraj',
			'slug_alt' => 'seraj',
			'status' => 'p'
		], [
			'id' => 902,
			'city_id' => 72,
			'name' => 'شهرک سعدی',
			'slug' => 'sharak-e-sadi',
			'slug_alt' => 'sharak-e-sadi',
			'status' => 'p'
		], [
			'id' => 903,
			'city_id' => 72,
			'name' => 'شهرک شهید بهشتی',
			'slug' => 'shahrakebeheshti',
			'slug_alt' => 'shahrak-beheshti',
			'status' => 'p'
		], [
			'id' => 904,
			'city_id' => 72,
			'name' => 'شهرک شهید مطهری',
			'slug' => 'motahharitown',
			'slug_alt' => 'shahrak-motahhari',
			'status' => 'p'
		], [
			'id' => 905,
			'city_id' => 72,
			'name' => 'شهرک عرفان',
			'slug' => 'shahrak-erfan',
			'slug_alt' => 'shahrak-erfan',
			'status' => 'p'
		], [
			'id' => 906,
			'city_id' => 72,
			'name' => 'شهرک فجر',
			'slug' => 'fajr-town',
			'slug_alt' => 'fajr-town',
			'status' => 'p'
		], [
			'id' => 907,
			'city_id' => 72,
			'name' => 'شهرک قصر قمشه',
			'slug' => 'qasre-qomsheh',
			'slug_alt' => 'qasre-qomsheh',
			'status' => 'p'
		], [
			'id' => 908,
			'city_id' => 72,
			'name' => 'شهرک کوشکک',
			'slug' => 'koshkek',
			'slug_alt' => 'koshkek',
			'status' => 'p'
		], [
			'id' => 909,
			'city_id' => 72,
			'name' => 'شهرک گلستان',
			'slug' => 'golestan',
			'slug_alt' => 'shahrak-golestaan',
			'status' => 'p'
		], [
			'id' => 910,
			'city_id' => 72,
			'name' => 'شهرک گلستان شمالی',
			'slug' => 'north-shahrak-golestan',
			'slug_alt' => 'north-shahrak-golestan',
			'status' => 'p'
		], [
			'id' => 911,
			'city_id' => 72,
			'name' => 'شهرک گلها',
			'slug' => 'shahrak-golha-shiraz',
			'slug_alt' => 'shahrak-golha',
			'status' => 'p'
		], [
			'id' => 912,
			'city_id' => 72,
			'name' => 'شهرک مخابرات',
			'slug' => 'shahrak-e-mokhaberat',
			'slug_alt' => 'shahrak-e-mokhaberat',
			'status' => 'p'
		], [
			'id' => 913,
			'city_id' => 72,
			'name' => 'شهرک مدرس',
			'slug' => 'shahrak-modares',
			'slug_alt' => 'shahrak-modares',
			'status' => 'p'
		], [
			'id' => 914,
			'city_id' => 72,
			'name' => 'شهرک مهدی آباد',
			'slug' => 'shahrak-mahdiabad',
			'slug_alt' => 'shahrak-mahdiabad',
			'status' => 'p'
		], [
			'id' => 915,
			'city_id' => 72,
			'name' => 'شهرک مهرگان',
			'slug' => 'mehregan',
			'slug_alt' => 'mehregan',
			'status' => 'p'
		], [
			'id' => 916,
			'city_id' => 72,
			'name' => 'شهرک نصر',
			'slug' => 'nasr',
			'slug_alt' => 'nasr',
			'status' => 'p'
		], [
			'id' => 917,
			'city_id' => 72,
			'name' => 'شهرک نواب صفوی',
			'slug' => 'shahrak-e-shahid-navvab-e-safavi',
			'slug_alt' => 'shahrak-e-shahid-navvab-e-safavi',
			'status' => 'p'
		], [
			'id' => 918,
			'city_id' => 72,
			'name' => 'شهرک نیروی انتظامی',
			'slug' => 'shahrak-nirou-entezamie',
			'slug_alt' => 'shahrak-nirou-entezamie',
			'status' => 'p'
		], [
			'id' => 919,
			'city_id' => 72,
			'name' => 'شهرک والفجر',
			'slug' => 'valfajr',
			'slug_alt' => 'valfajr',
			'status' => 'p'
		], [
			'id' => 920,
			'city_id' => 72,
			'name' => 'شهرک ولیعصر',
			'slug' => 'shahrak-valiasr',
			'slug_alt' => 'shahrak-valiasr',
			'status' => 'p'
		], [
			'id' => 921,
			'city_id' => 72,
			'name' => 'شهید بهنام امیری',
			'slug' => 'shahid-amiri',
			'slug_alt' => 'shahid-amiri',
			'status' => 'p'
		], [
			'id' => 922,
			'city_id' => 72,
			'name' => 'شیخ علی چوپان',
			'slug' => 'sheikh-ali-choupan',
			'slug_alt' => 'sheikh-ali-choupan',
			'status' => 'p'
		], [
			'id' => 923,
			'city_id' => 72,
			'name' => 'شیشه گری',
			'slug' => 'shishehgari',
			'slug_alt' => 'shishehgari',
			'status' => 'p'
		], [
			'id' => 924,
			'city_id' => 72,
			'name' => 'صاحب الزمان',
			'slug' => 'saheb-al-zaman-shiraz',
			'slug_alt' => 'saheb-al-zaman',
			'status' => 'p'
		], [
			'id' => 925,
			'city_id' => 72,
			'name' => 'صاحب دیوان',
			'slug' => 'saheb-divan',
			'slug_alt' => 'saheb-divan',
			'status' => 'p'
		], [
			'id' => 926,
			'city_id' => 72,
		'name' => 'عادل آباد (بلوار عدالت)',
			'slug' => 'edalatblvd',
			'slug_alt' => 'edalat-boulevard',
			'status' => 'p'
		], [
			'id' => 927,
			'city_id' => 72,
			'name' => 'عفیف آباد',
			'slug' => 'afifabad',
			'slug_alt' => 'afif-abad',
			'status' => 'p'
		], [
			'id' => 928,
			'city_id' => 72,
			'name' => 'علی آباد',
			'slug' => 'ali-abad-shiraz',
			'slug_alt' => 'ali-abad',
			'status' => 'p'
		], [
			'id' => 929,
			'city_id' => 72,
			'name' => 'فرزانگان',
			'slug' => 'farzanegan',
			'slug_alt' => 'farzanegan',
			'status' => 'p'
		], [
			'id' => 930,
			'city_id' => 72,
			'name' => 'فرهنگ شهر',
			'slug' => 'farhangshahr',
			'slug_alt' => 'farhang-shahr',
			'status' => 'p'
		], [
			'id' => 931,
			'city_id' => 72,
			'name' => 'فرهنگیان',
			'slug' => 'farhangian-shiraz',
			'slug_alt' => 'farhangian',
			'status' => 'p'
		], [
			'id' => 932,
			'city_id' => 72,
			'name' => 'فسا',
			'slug' => 'fasa',
			'slug_alt' => 'fasa',
			'status' => 'p'
		], [
			'id' => 933,
			'city_id' => 72,
			'name' => 'فضل آباد',
			'slug' => 'fazl-abad',
			'slug_alt' => 'fazl-abad',
			'status' => 'p'
		], [
			'id' => 934,
			'city_id' => 72,
			'name' => 'فضیلت',
			'slug' => 'fazilatblvd',
			'slug_alt' => 'fazilat-boulevard',
			'status' => 'p'
		], [
			'id' => 935,
			'city_id' => 72,
			'name' => 'قدوسی شرقی',
			'slug' => 'eastghoddusi',
			'slug_alt' => 'east-ghodoosi',
			'status' => 'p'
		], [
			'id' => 936,
			'city_id' => 72,
			'name' => 'قدوسی غربی',
			'slug' => 'westghoddusi',
			'slug_alt' => 'west-ghodoosi',
			'status' => 'p'
		], [
			'id' => 937,
			'city_id' => 72,
			'name' => 'قصرالدشت',
			'slug' => 'qasrdasht',
			'slug_alt' => 'ghasr-dasht',
			'status' => 'p'
		], [
			'id' => 938,
			'city_id' => 72,
			'name' => 'قلعه شاهزاده بیگم',
			'slug' => 'ghaleh-shahzadeh-bagom',
			'slug_alt' => 'ghaleh-shahzadeh-bagom',
			'status' => 'p'
		], [
			'id' => 939,
			'city_id' => 72,
			'name' => 'قلعه قبله',
			'slug' => 'ghaleh-ghebleh',
			'slug_alt' => 'ghaleh-ghebleh',
			'status' => 'p'
		], [
			'id' => 940,
			'city_id' => 72,
			'name' => 'قلعه نو',
			'slug' => 'ghale-no',
			'slug_alt' => 'ghale-no',
			'status' => 'p'
		], [
			'id' => 941,
			'city_id' => 72,
			'name' => 'کاراندیش',
			'slug' => 'karandish',
			'slug_alt' => 'karandish',
			'status' => 'p'
		], [
			'id' => 942,
			'city_id' => 72,
			'name' => 'کازرون',
			'slug' => 'kazerun',
			'slug_alt' => 'kazerun',
			'status' => 'p'
		], [
			'id' => 943,
			'city_id' => 72,
			'name' => 'کفترک',
			'slug' => 'kaftarak',
			'slug_alt' => 'kaftarak',
			'status' => 'p'
		], [
			'id' => 944,
			'city_id' => 72,
			'name' => 'کوزه گری',
			'slug' => 'koozehgari',
			'slug_alt' => 'koozehgari',
			'status' => 'p'
		], [
			'id' => 945,
			'city_id' => 72,
			'name' => 'کوی آزادی',
			'slug' => 'kuy-azadi',
			'slug_alt' => 'kuy-azadi',
			'status' => 'p'
		], [
			'id' => 946,
			'city_id' => 72,
			'name' => 'کوی زهرا',
			'slug' => 'kuyezahra',
			'slug_alt' => 'kuy-zahra',
			'status' => 'p'
		], [
			'id' => 947,
			'city_id' => 72,
			'name' => 'کوی فرهنگیان',
			'slug' => 'kuy-farhangian-shiraz',
			'slug_alt' => 'kuy-farhangian',
			'status' => 'p'
		], [
			'id' => 948,
			'city_id' => 72,
			'name' => 'کوی قضات',
			'slug' => 'kuy-ghozat',
			'slug_alt' => 'kuy-ghozat',
			'status' => 'p'
		], [
			'id' => 949,
			'city_id' => 72,
			'name' => 'کوی ولیعصر',
			'slug' => 'kuy-valiasr',
			'slug_alt' => 'kuy-valiasr',
			'status' => 'p'
		], [
			'id' => 950,
			'city_id' => 72,
			'name' => 'کوی یاس',
			'slug' => 'kuy-yas',
			'slug_alt' => 'kuy-yas',
			'status' => 'p'
		], [
			'id' => 951,
			'city_id' => 72,
			'name' => 'کیان شهر',
			'slug' => 'kian-shahr-shiraz',
			'slug_alt' => 'kian-shahr',
			'status' => 'p'
		], [
			'id' => 952,
			'city_id' => 72,
			'name' => 'گلدشت',
			'slug' => 'goldasht-shiraz',
			'slug_alt' => 'goldasht',
			'status' => 'p'
		], [
			'id' => 953,
			'city_id' => 72,
			'name' => 'گلدشت حافظ',
			'slug' => 'goldashthafez',
			'slug_alt' => 'goldasht-hafez',
			'status' => 'p'
		], [
			'id' => 954,
			'city_id' => 72,
			'name' => 'گلدشت محمدی',
			'slug' => 'goldasht-mohammadi',
			'slug_alt' => 'goldasht-mohammadi',
			'status' => 'p'
		], [
			'id' => 955,
			'city_id' => 72,
			'name' => 'گلدشت معالی آباد',
			'slug' => 'goldasht-moaliabad',
			'slug_alt' => 'goldasht-moaliabad',
			'status' => 'p'
		], [
			'id' => 956,
			'city_id' => 72,
			'name' => 'گلشن',
			'slug' => 'golshan',
			'slug_alt' => 'golshan',
			'status' => 'p'
		], [
			'id' => 957,
			'city_id' => 72,
			'name' => 'گلکوب',
			'slug' => 'golkoub',
			'slug_alt' => 'golkoub',
			'status' => 'p'
		], [
			'id' => 958,
			'city_id' => 72,
			'name' => 'گود عربان',
			'slug' => 'god-araban',
			'slug_alt' => 'god-araban',
			'status' => 'p'
		], [
			'id' => 959,
			'city_id' => 72,
			'name' => 'گویم',
			'slug' => 'gouyom',
			'slug_alt' => 'gouyom',
			'status' => 'p'
		], [
			'id' => 960,
			'city_id' => 72,
			'name' => 'لاله',
			'slug' => 'laleh',
			'slug_alt' => 'laleh',
			'status' => 'p'
		], [
			'id' => 961,
			'city_id' => 72,
			'name' => 'لب آب',
			'slug' => 'lab-e-ab',
			'slug_alt' => 'lab-e-ab',
			'status' => 'p'
		], [
			'id' => 962,
			'city_id' => 72,
			'name' => 'لشکری',
			'slug' => 'lashkari',
			'slug_alt' => 'lashkari',
			'status' => 'p'
		], [
			'id' => 963,
			'city_id' => 72,
			'name' => 'ماه فیروزان',
			'slug' => 'mah-firouzan',
			'slug_alt' => 'mah-firouzan',
			'status' => 'p'
		], [
			'id' => 964,
			'city_id' => 72,
			'name' => 'محراب',
			'slug' => 'mehrab',
			'slug_alt' => 'mehrab',
			'status' => 'p'
		], [
			'id' => 965,
			'city_id' => 72,
		'name' => 'محله انجیر (کلبه)',
			'slug' => 'kolbeh',
			'slug_alt' => 'kolbeh',
			'status' => 'p'
		], [
			'id' => 966,
			'city_id' => 72,
			'name' => 'محله سر دزک',
			'slug' => 'dozak',
			'slug_alt' => 'dozak',
			'status' => 'p'
		], [
			'id' => 967,
			'city_id' => 72,
			'name' => 'محله سنگ سیاه',
			'slug' => 'kuy-sang-siah',
			'slug_alt' => 'kuy-sang-siah',
			'status' => 'p'
		], [
			'id' => 968,
			'city_id' => 72,
		'name' => 'محله طلاب (نیستان)',
			'slug' => 'kuy-tollab',
			'slug_alt' => 'kuy-tollab',
			'status' => 'p'
		], [
			'id' => 969,
			'city_id' => 72,
			'name' => 'محمدیه',
			'slug' => 'mohammadiyeh-shiraz',
			'slug_alt' => 'mohammadiyeh',
			'status' => 'p'
		], [
			'id' => 970,
			'city_id' => 72,
			'name' => 'محمودیه',
			'slug' => 'mahmoudieh',
			'slug_alt' => 'mahmoudieh',
			'status' => 'p'
		], [
			'id' => 971,
			'city_id' => 72,
			'name' => 'مرودشت',
			'slug' => 'marvdasht',
			'slug_alt' => 'marvdasht',
			'status' => 'p'
		], [
			'id' => 972,
			'city_id' => 72,
			'name' => 'مسلم',
			'slug' => 'moslem',
			'slug_alt' => 'moslem',
			'status' => 'p'
		], [
			'id' => 973,
			'city_id' => 72,
			'name' => 'مشیر غربی',
			'slug' => 'west-moshir',
			'slug_alt' => 'west-moshir',
			'status' => 'p'
		], [
			'id' => 974,
			'city_id' => 72,
			'name' => 'معالی آباد',
			'slug' => 'moaliabad',
			'slug_alt' => 'moaliabad',
			'status' => 'p'
		], [
			'id' => 975,
			'city_id' => 72,
			'name' => 'مقر',
			'slug' => 'maqar',
			'slug_alt' => 'maqar',
			'status' => 'p'
		], [
			'id' => 976,
			'city_id' => 72,
			'name' => 'ملاصدرا',
			'slug' => 'mollasadra',
			'slug_alt' => 'molla-sadra',
			'status' => 'p'
		], [
			'id' => 977,
			'city_id' => 72,
			'name' => 'منصورآباد',
			'slug' => 'mansoor-abad',
			'slug_alt' => 'mansoor-abad',
			'status' => 'p'
		], [
			'id' => 978,
			'city_id' => 72,
			'name' => 'منطقه هوایی دوران',
			'slug' => 'dowran',
			'slug_alt' => 'paygah-havayi',
			'status' => 'p'
		], [
			'id' => 979,
			'city_id' => 72,
			'name' => 'مهدیه',
			'slug' => 'mahdiyeh',
			'slug_alt' => 'mahdiyeh',
			'status' => 'p'
		], [
			'id' => 980,
			'city_id' => 72,
			'name' => 'مهدی آباد',
			'slug' => 'mahdi-abad',
			'slug_alt' => 'mahdi-abad',
			'status' => 'p'
		], [
			'id' => 981,
			'city_id' => 72,
			'name' => 'میانرود',
			'slug' => 'mianrood',
			'slug_alt' => 'mianrood',
			'status' => 'p'
		], [
			'id' => 982,
			'city_id' => 72,
			'name' => 'میدان شاه',
			'slug' => 'shah-square',
			'slug_alt' => 'shah-square',
			'status' => 'p'
		], [
			'id' => 983,
			'city_id' => 72,
			'name' => 'نارنجستان',
			'slug' => 'narenjestan',
			'slug_alt' => 'narenjestan',
			'status' => 'p'
		], [
			'id' => 984,
			'city_id' => 72,
			'name' => 'نشاط',
			'slug' => 'neshat-shiraz',
			'slug_alt' => 'neshat',
			'status' => 'p'
		], [
			'id' => 985,
			'city_id' => 72,
			'name' => 'نصرآباد',
			'slug' => 'nasr-abad',
			'slug_alt' => 'nasr-abad',
			'status' => 'p'
		], [
			'id' => 986,
			'city_id' => 72,
			'name' => 'نیایش',
			'slug' => 'niayesh',
			'slug_alt' => 'niayesh',
			'status' => 'p'
		], [
			'id' => 987,
			'city_id' => 72,
		'name' => 'وحدت (بلوار مدرس)',
			'slug' => 'modarresblvd',
			'slug_alt' => 'modarresblvd',
			'status' => 'p'
		], [
			'id' => 988,
			'city_id' => 72,
			'name' => 'وزیرآباد',
			'slug' => 'vazir-abad',
			'slug_alt' => 'vazir-abad',
			'status' => 'p'
		], [
			'id' => 989,
			'city_id' => 72,
			'name' => 'وصال',
			'slug' => 'vesal',
			'slug_alt' => 'vesal',
			'status' => 'p'
		], [
			'id' => 990,
			'city_id' => 72,
			'name' => 'ویلاشهر کیمیا',
			'slug' => 'kimia-villa-complex',
			'slug_alt' => 'kimia-villa-complex',
			'status' => 'p'
		], [
			'id' => 991,
			'city_id' => 72,
			'name' => 'هفت تنان',
			'slug' => 'haft-tanan',
			'slug_alt' => 'haft-tanan',
			'status' => 'p'
		], [
			'id' => 992,
			'city_id' => 72,
			'name' => 'هویزه',
			'slug' => 'hoveyzeh',
			'slug_alt' => 'hoveyzeh',
			'status' => 'p'
		], [
			'id' => 993,
			'city_id' => 43,
			'name' => 'آریاشهر',
			'slug' => 'ariyashahr',
			'slug_alt' => 'ariya-shahr',
			'status' => 'p'
		], [
			'id' => 994,
			'city_id' => 43,
			'name' => 'امانیه',
			'slug' => 'amaniyeh-ahvaz',
			'slug_alt' => 'amanieh',
			'status' => 'p'
		], [
			'id' => 995,
			'city_id' => 43,
			'name' => 'باهنر',
			'slug' => 'bahonar',
			'slug_alt' => 'bahonar',
			'status' => 'p'
		], [
			'id' => 996,
			'city_id' => 43,
			'name' => 'بهارستان',
			'slug' => 'baharestan-ahvaz',
			'slug_alt' => 'baharestan-ahvaz',
			'status' => 'p'
		], [
			'id' => 997,
			'city_id' => 43,
			'name' => 'پادادشهر',
			'slug' => 'padadshahr',
			'slug_alt' => 'padadshahr',
			'status' => 'p'
		], [
			'id' => 998,
			'city_id' => 43,
			'name' => 'پردیس',
			'slug' => 'pardis-ahvaz',
			'slug_alt' => 'parddis',
			'status' => 'p'
		], [
			'id' => 999,
			'city_id' => 43,
			'name' => 'پیروزی',
			'slug' => 'piroozi',
			'slug_alt' => 'pirozi',
			'status' => 'p'
		], [
			'id' => 1000,
			'city_id' => 43,
			'name' => 'حصیرآباد',
			'slug' => 'hasirabad',
			'slug_alt' => 'hasir-abad',
			'status' => 'p'
		]]);

		\DB::table('api_districts')->insert([[
			'id' => 1001,
			'city_id' => 43,
			'name' => 'دغاغله',
			'slug' => 'daghagheleh',
			'slug_alt' => 'daghagheleh',
			'status' => 'p'
		], [
			'id' => 1002,
			'city_id' => 43,
			'name' => 'رسالت',
			'slug' => 'resalat',
			'slug_alt' => 'resaalat',
			'status' => 'p'
		], [
			'id' => 1003,
			'city_id' => 43,
			'name' => 'زرگان',
			'slug' => 'zergan',
			'slug_alt' => 'zergan',
			'status' => 'p'
		], [
			'id' => 1004,
			'city_id' => 43,
			'name' => 'زیباشهر',
			'slug' => 'zibashahr-ahvaz',
			'slug_alt' => 'ziba-shaahr',
			'status' => 'p'
		], [
			'id' => 1005,
			'city_id' => 43,
			'name' => 'زیتون کارگری',
			'slug' => 'zeytunkargari',
			'slug_alt' => 'zeitoun-kargari',
			'status' => 'p'
		], [
			'id' => 1006,
			'city_id' => 43,
			'name' => 'زیتون کارمندی',
			'slug' => 'zeytunkarmandi',
			'slug_alt' => 'zeitoun-karmandi',
			'status' => 'p'
		], [
			'id' => 1007,
			'city_id' => 43,
			'name' => 'سپیدار',
			'slug' => 'sepidar',
			'slug_alt' => 'sepidar',
			'status' => 'p'
		], [
			'id' => 1008,
			'city_id' => 43,
			'name' => 'سیصد دستگاه',
			'slug' => 'sisad-dastgah',
			'slug_alt' => 'sisad-dastgah',
			'status' => 'p'
		], [
			'id' => 1009,
			'city_id' => 43,
			'name' => 'شریعتی جنوبی',
			'slug' => 'shariatijonoobi',
			'slug_alt' => 'south-shariati',
			'status' => 'p'
		], [
			'id' => 1010,
			'city_id' => 43,
			'name' => 'شهرک آغاجری',
			'slug' => 'shahrak-e-aghajari',
			'slug_alt' => 'shahrak-aghajari',
			'status' => 'p'
		], [
			'id' => 1011,
			'city_id' => 43,
			'name' => 'شهرک حفاری',
			'slug' => 'shahrak-e-haffari',
			'slug_alt' => 'shahrak-hafari',
			'status' => 'p'
		], [
			'id' => 1012,
			'city_id' => 43,
			'name' => 'شهرک دانشگاه',
			'slug' => 'shahrakdaneshgah',
			'slug_alt' => 'shahrak-daneshgaah',
			'status' => 'p'
		], [
			'id' => 1013,
			'city_id' => 43,
			'name' => 'شهرک نفت',
			'slug' => 'shahraknaft',
			'slug_alt' => 'shahrak-naftt',
			'status' => 'p'
		], [
			'id' => 1014,
			'city_id' => 43,
			'name' => 'صد دستگاه',
			'slug' => 'saddastgah',
			'slug_alt' => 'sad-dastgaah',
			'status' => 'p'
		], [
			'id' => 1015,
			'city_id' => 43,
			'name' => 'طالقانی',
			'slug' => 'taleghani',
			'slug_alt' => 'taleghani',
			'status' => 'p'
		], [
			'id' => 1016,
			'city_id' => 43,
			'name' => 'فاز دو پاداد',
			'slug' => 'padad-phase-2',
			'slug_alt' => 'padad-phase2',
			'status' => 'p'
		], [
			'id' => 1017,
			'city_id' => 43,
			'name' => 'فاز یک پادادشهر',
			'slug' => 'padadshahr-phase-1',
			'slug_alt' => 'padshahr-phase1',
			'status' => 'p'
		], [
			'id' => 1018,
			'city_id' => 43,
			'name' => 'فرهنگ شهر',
			'slug' => 'farhangshahr-ahvaz',
			'slug_alt' => 'farhang-shahr-ahvaz',
			'status' => 'p'
		], [
			'id' => 1019,
			'city_id' => 43,
			'name' => 'فولادشهر',
			'slug' => 'fooladshahr-ahvaz',
			'slug_alt' => 'fooladshahr-ahvaz',
			'status' => 'p'
		], [
			'id' => 1020,
			'city_id' => 43,
			'name' => 'کانتکس',
			'slug' => 'cantex',
			'slug_alt' => 'cantex',
			'status' => 'p'
		], [
			'id' => 1021,
			'city_id' => 43,
		'name' => 'کمپلو جنوبی (کوی انقلاب)',
			'slug' => 'camplojonoobi',
			'slug_alt' => 'kuy-enghelab',
			'status' => 'p'
		], [
			'id' => 1022,
			'city_id' => 43,
		'name' => 'کمپلوی شمالی (لشکر)',
			'slug' => 'camploshomali',
			'slug_alt' => 'lashkar-ahvaz',
			'status' => 'p'
		], [
			'id' => 1023,
			'city_id' => 43,
			'name' => 'کوت عبدالله',
			'slug' => 'kut-abdollah',
			'slug_alt' => 'kut-abdollah',
			'status' => 'p'
		], [
			'id' => 1024,
			'city_id' => 43,
		'name' => 'کوروش (کوی ملت)',
			'slug' => 'koorosh',
			'slug_alt' => 'koorosh',
			'status' => 'p'
		], [
			'id' => 1025,
			'city_id' => 43,
			'name' => 'کوی رمضان',
			'slug' => 'kooyramezan',
			'slug_alt' => 'kuy-ramezan',
			'status' => 'p'
		], [
			'id' => 1026,
			'city_id' => 43,
			'name' => 'کوی سلطان منش',
			'slug' => 'soltanmanesh',
			'slug_alt' => 'kuy-soltan-manesh',
			'status' => 'p'
		], [
			'id' => 1027,
			'city_id' => 43,
			'name' => 'کوی علوی',
			'slug' => 'kooyealavi',
			'slug_alt' => 'kuy-alavi',
			'status' => 'p'
		], [
			'id' => 1028,
			'city_id' => 43,
			'name' => 'کوی فرهنگیان',
			'slug' => 'farhangian',
			'slug_alt' => 'kuy-farhangian',
			'status' => 'p'
		], [
			'id' => 1029,
			'city_id' => 43,
			'name' => 'کوی مدرس',
			'slug' => 'kooy-e-modarres',
			'slug_alt' => 'kuy-modarres',
			'status' => 'p'
		], [
			'id' => 1030,
			'city_id' => 43,
			'name' => 'کوی مهدیس',
			'slug' => 'mahdis',
			'slug_alt' => 'kuy-mahdis',
			'status' => 'p'
		], [
			'id' => 1031,
			'city_id' => 43,
			'name' => 'کوی نبوت',
			'slug' => 'nabovvat',
			'slug_alt' => 'kuy-nabovvat',
			'status' => 'p'
		], [
			'id' => 1032,
			'city_id' => 43,
			'name' => 'کوی نفت',
			'slug' => 'kooyenaft',
			'slug_alt' => 'naft',
			'status' => 'p'
		], [
			'id' => 1033,
			'city_id' => 43,
			'name' => 'کیانپارس ',
			'slug' => 'kianpars',
			'slug_alt' => 'kianpars',
			'status' => 'p'
		], [
			'id' => 1034,
			'city_id' => 43,
			'name' => 'کیانشهر',
			'slug' => 'kianshahr',
			'slug_alt' => 'kian-shahr',
			'status' => 'p'
		], [
			'id' => 1035,
			'city_id' => 43,
			'name' => 'کیان آباد',
			'slug' => 'kianabad',
			'slug_alt' => 'kian-abad',
			'status' => 'p'
		], [
			'id' => 1036,
			'city_id' => 43,
			'name' => 'گلستان',
			'slug' => 'golestan-ahvaz',
			'slug_alt' => 'golestan',
			'status' => 'p'
		], [
			'id' => 1037,
			'city_id' => 43,
			'name' => 'لشکرآباد',
			'slug' => 'lashkarabad',
			'slug_alt' => 'lashkar-abad',
			'status' => 'p'
		], [
			'id' => 1038,
			'city_id' => 43,
			'name' => 'معین زاده',
			'slug' => 'moeinzadeh',
			'slug_alt' => 'moeinzadeh',
			'status' => 'p'
		], [
			'id' => 1039,
			'city_id' => 43,
			'name' => 'ملی راه',
			'slug' => 'mellirah',
			'slug_alt' => 'meli-rah',
			'status' => 'p'
		], [
			'id' => 1040,
			'city_id' => 43,
			'name' => 'نادری',
			'slug' => 'naderi',
			'slug_alt' => 'naderi',
			'status' => 'p'
		], [
			'id' => 1041,
			'city_id' => 43,
			'name' => 'نیوسایت',
			'slug' => 'newsite',
			'slug_alt' => 'new-side',
			'status' => 'p'
		], [
			'id' => 1042,
			'city_id' => 43,
			'name' => 'یوسفی',
			'slug' => 'yoosefi',
			'slug_alt' => 'yousefi',
			'status' => 'p'
		], [
			'id' => 1043,
			'city_id' => 103,
			'name' => 'آذر',
			'slug' => 'azar',
			'slug_alt' => 'azar',
			'status' => 'p'
		], [
			'id' => 1044,
			'city_id' => 103,
			'name' => 'آزادگان',
			'slug' => 'azadegan-qom',
			'slug_alt' => 'azadegan',
			'status' => 'p'
		], [
			'id' => 1045,
			'city_id' => 103,
			'name' => 'امام',
			'slug' => 'emam',
			'slug_alt' => 'emam',
			'status' => 'p'
		], [
			'id' => 1046,
			'city_id' => 103,
			'name' => 'امامزاده ابراهیم',
			'slug' => 'emamzadehebrahim',
			'slug_alt' => 'emamzade-ebrahim',
			'status' => 'p'
		], [
			'id' => 1047,
			'city_id' => 103,
			'name' => 'انسجام',
			'slug' => 'ensejam',
			'slug_alt' => 'ensejam',
			'status' => 'p'
		], [
			'id' => 1048,
			'city_id' => 103,
			'name' => 'انصار الحسین',
			'slug' => 'ansar',
			'slug_alt' => 'ansar-alhossein',
			'status' => 'p'
		], [
			'id' => 1049,
			'city_id' => 103,
		'name' => 'انقلاب (چهارمردان)',
			'slug' => 'enqelab-ghom',
			'slug_alt' => 'enqelab',
			'status' => 'p'
		], [
			'id' => 1050,
			'city_id' => 103,
		'name' => 'باجک (۱۹ دی)',
			'slug' => 'bajak',
			'slug_alt' => '19-dey',
			'status' => 'p'
		], [
			'id' => 1051,
			'city_id' => 103,
			'name' => 'بلوار ۱۵ خرداد',
			'slug' => '15khordad',
			'slug_alt' => '15-khordad',
			'status' => 'p'
		], [
			'id' => 1052,
			'city_id' => 103,
			'name' => 'بلوار امین',
			'slug' => 'amin',
			'slug_alt' => 'amin-boulevard',
			'status' => 'p'
		], [
			'id' => 1053,
			'city_id' => 103,
			'name' => 'بلوار کاشانی',
			'slug' => 'kashani',
			'slug_alt' => 'kashani-boulevard',
			'status' => 'p'
		], [
			'id' => 1054,
			'city_id' => 103,
			'name' => 'بنیاد',
			'slug' => 'bonyad',
			'slug_alt' => 'bonyad',
			'status' => 'p'
		], [
			'id' => 1055,
			'city_id' => 103,
			'name' => 'پردیسان',
			'slug' => 'pardisan-ghom',
			'slug_alt' => 'pardisan-qom',
			'status' => 'p'
		], [
			'id' => 1056,
			'city_id' => 103,
			'name' => 'پلیس',
			'slug' => 'police',
			'slug_alt' => 'police',
			'status' => 'p'
		], [
			'id' => 1057,
			'city_id' => 103,
			'name' => 'پیام نور',
			'slug' => 'payamenoor',
			'slug_alt' => 'payame-noor',
			'status' => 'p'
		], [
			'id' => 1058,
			'city_id' => 103,
			'name' => 'توحید',
			'slug' => 'tohid-ghom',
			'slug_alt' => 'tohid',
			'status' => 'p'
		], [
			'id' => 1059,
			'city_id' => 103,
			'name' => 'جمهوری',
			'slug' => 'jomhoori',
			'slug_alt' => 'jomhoori-eslami',
			'status' => 'p'
		], [
			'id' => 1060,
			'city_id' => 103,
			'name' => 'حرم',
			'slug' => 'haram',
			'slug_alt' => 'haram',
			'status' => 'p'
		], [
			'id' => 1061,
			'city_id' => 103,
			'name' => 'دانیال',
			'slug' => 'danial',
			'slug_alt' => 'danial',
			'status' => 'p'
		], [
			'id' => 1062,
			'city_id' => 103,
			'name' => 'دورشهر',
			'slug' => 'dourshahr',
			'slug_alt' => 'dourshahr',
			'status' => 'p'
		], [
			'id' => 1063,
			'city_id' => 103,
		'name' => 'زنبیل آباد (شهید صدوقی)',
			'slug' => 'zanbilabad',
			'slug_alt' => 'shahid-sadooqi',
			'status' => 'p'
		], [
			'id' => 1064,
			'city_id' => 103,
			'name' => 'سالاریه',
			'slug' => 'Salarieh',
			'slug_alt' => 'salarieh',
			'status' => 'p'
		], [
			'id' => 1065,
			'city_id' => 103,
			'name' => 'سمیه',
			'slug' => 'somayyeh',
			'slug_alt' => 'somayeh',
			'status' => 'p'
		], [
			'id' => 1066,
			'city_id' => 103,
			'name' => 'شهرک قدس',
			'slug' => 'qods',
			'slug_alt' => 'shahrak-qods',
			'status' => 'p'
		], [
			'id' => 1067,
			'city_id' => 103,
			'name' => 'شهید بهشتی',
			'slug' => 'beheshti',
			'slug_alt' => 'shahid-beheshti',
			'status' => 'p'
		], [
			'id' => 1068,
			'city_id' => 103,
			'name' => 'صفاشهر',
			'slug' => 'safashahr',
			'slug_alt' => 'safa-shahar',
			'status' => 'p'
		], [
			'id' => 1069,
			'city_id' => 103,
			'name' => 'صفائیه',
			'slug' => 'safaeieh',
			'slug_alt' => 'safaeieh',
			'status' => 'p'
		], [
			'id' => 1070,
			'city_id' => 103,
			'name' => 'عطاران',
			'slug' => 'attaran',
			'slug_alt' => 'attaran',
			'status' => 'p'
		], [
			'id' => 1071,
			'city_id' => 103,
			'name' => 'عمار یاسر',
			'slug' => 'ammareyaser',
			'slug_alt' => 'ammar-yasir',
			'status' => 'p'
		], [
			'id' => 1072,
			'city_id' => 103,
			'name' => 'کلهری',
			'slug' => 'kalhori',
			'slug_alt' => 'kalhori',
			'status' => 'p'
		], [
			'id' => 1073,
			'city_id' => 103,
			'name' => 'کیوانفر',
			'slug' => 'keyvanfar',
			'slug_alt' => 'keyvanfar',
			'status' => 'p'
		], [
			'id' => 1074,
			'city_id' => 103,
			'name' => 'گلزار',
			'slug' => 'golzar',
			'slug_alt' => 'golzar',
			'status' => 'p'
		], [
			'id' => 1075,
			'city_id' => 103,
			'name' => 'مدرس',
			'slug' => 'modarres',
			'slug_alt' => 'modarres',
			'status' => 'p'
		], [
			'id' => 1076,
			'city_id' => 103,
			'name' => 'هفت تیر',
			'slug' => 'haftetir-ghom',
			'slug_alt' => 'haft-e-tir-qom',
			'status' => 'p'
		], [
			'id' => 1077,
			'city_id' => 103,
			'name' => 'هنرستان',
			'slug' => 'honarestan-ghom',
			'slug_alt' => 'honarestan-qom',
			'status' => 'p'
		], [
			'id' => 1078,
			'city_id' => 103,
			'name' => 'یزدان شهر',
			'slug' => 'yazdanshahr',
			'slug_alt' => 'yazdan-shahr',
			'status' => 'p'
		]]);

 		$cities = DB::table('api_cities')->whereNotIn('id', [365, 356, 156, 244, 72, 43, 103])
					->where('status', 'p')
					->get(['id', 'name']);

		foreach($cities as $city) {
			$districts[] = [
				'city_id' => $city->id,
				'name' => $city->name,
				'status' => 'p',
			];
		}

		DB::table('api_districts')->insert($districts);
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down(): void
    {
		Schema::dropIfExists('api_districts');
	}
}
