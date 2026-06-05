<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Morilog\Jalali\Jalalian;

class AddFieldsToServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_membership_services', function (Blueprint $table) {
            $table->unsignedInteger('terminate_cause_id')->nullable();
            $table->foreign('terminate_cause_id')->references('id')->on('api_terminate_causes');
            $table->text('comment')->nullable();
            $table->string('status',1)->default('a'); // a => approved, t => terminated
            $table->date('terminated_date')->nullable();
            $table->date('service_date')->nullable();
            $table->integer('return_amount')->nullable();
            $table->boolean('is_deduction_sales_expert')->default(false);

            // Index
            $table->index('status');
            $table->index('service_date');
            $table->index('terminated_date');
        });


        Schema::table('api_it_takhfif_services', function (Blueprint $table) {
            $table->unsignedInteger('terminate_cause_id')->nullable();
            $table->foreign('terminate_cause_id')->references('id')->on('api_terminate_causes');
            $table->text('comment')->nullable();
            $table->string('status',1)->default('a'); // a => approved, t => terminated
            $table->date('terminated_date')->nullable();
            $table->date('service_date')->nullable();
            $table->integer('return_amount')->nullable();
            $table->boolean('is_deduction_sales_expert')->default(false);

            // Index
            $table->index('status');
            $table->index('service_date');
            $table->index('terminated_date');
        });


        Schema::table('api_banner_services', function (Blueprint $table) {
            $table->unsignedInteger('terminate_cause_id')->nullable();
            $table->foreign('terminate_cause_id')->references('id')->on('api_terminate_causes');
            $table->text('comment')->nullable();
            $table->string('status',1)->default('a'); // a => approved, t => terminated
            $table->date('terminated_date')->nullable();
            $table->date('service_date')->nullable();
            $table->integer('return_amount')->nullable();
            $table->boolean('is_deduction_sales_expert')->default(false);

            // Index
            $table->index('status');
            $table->index('service_date');
            $table->index('terminated_date');
        });

        $allServices = [
            "membership"=> [
                [
                    "service_id"=> 11869,
                    "service_date"=> "1401-06-29"
                ],
                [
                    "service_id"=> 11870,
                    "service_date"=> "1401-06-21"
                ],
                [
                    "service_id"=> 11871,
                    "service_date"=> "1401-06-26"
                ],
                [
                    "service_id"=> 11872,
                    "service_date"=> "1401-06-30"
                ],
                [
                    "service_id"=> 11873,
                    "service_date"=> "1401-06-29"
                ],
                [
                    "service_id"=> 11874,
                    "service_date"=> "1401-06-29"
                ],
                [
                    "service_id"=> 11875,
                    "service_date"=> "1401-06-29"
                ],
                [
                    "service_id"=> 11876,
                    "service_date"=> "1401-06-31"
                ],
                [
                    "service_id"=> 11877,
                    "service_date"=> "1401-06-16"
                ],
                [
                    "service_id"=> 11878,
                    "service_date"=> "1401-07-06"
                ],
                [
                    "service_id"=> 11879,
                    "service_date"=> "1401-06-27"
                ],
                [
                    "service_id"=> 11880,
                    "service_date"=> "1401-06-29"
                ],
                [
                    "service_id"=> 11881,
                    "service_date"=> "1401-07-06"
                ],
                [
                    "service_id"=> 11882,
                    "service_date"=> "1401-06-28"
                ],
                [
                    "service_id"=> 11883,
                    "service_date"=> "1401-07-09"
                ],
                [
                    "service_id"=> 11884,
                    "service_date"=> "1401-07-01"
                ],
                [
                    "service_id"=> 11895,
                    "service_date"=> "1401-07-10"
                ],
                [
                    "service_id"=> 11896,
                    "service_date"=> "1401-06-28"
                ],
                [
                    "service_id"=> 11897,
                    "service_date"=> "1401-06-28"
                ],
                [
                    "service_id"=> 11898,
                    "service_date"=> "1401-06-31"
                ],
                [
                    "service_id"=> 11899,
                    "service_date"=> "1401-06-29"
                ],
                [
                    "service_id"=> 11900,
                    "service_date"=> "1401-06-28"
                ],
                [
                    "service_id"=> 11901,
                    "service_date"=> "1401-06-21"
                ],
                [
                    "service_id"=> 11902,
                    "service_date"=> "1401-07-12"
                ],
                [
                    "service_id"=> 11903,
                    "service_date"=> "1401-07-12"
                ],
                [
                    "service_id"=> 11931,
                    "service_date"=> "1401-07-02"
                ],
                [
                    "service_id"=> 11943,
                    "service_date"=> "1401-07-17"
                ],
                [
                    "service_id"=> 11944,
                    "service_date"=> "1401-07-17"
                ],
                [
                    "service_id"=> 11949,
                    "service_date"=> "1401-07-16"
                ],
                [
                    "service_id"=> 11959,
                    "service_date"=> "1401-06-22"
                ],
                [
                    "service_id"=> 11976,
                    "service_date"=> "1401-07-17"
                ],
                [
                    "service_id"=> 11994,
                    "service_date"=> "1401-07-21"
                ],
                [
                    "service_id"=> 11998,
                    "service_date"=> "1401-07-19"
                ],
                [
                    "service_id"=> 11999,
                    "service_date"=> "1401-07-21"
                ],
                [
                    "service_id"=> 12005,
                    "service_date"=> "1401-07-19"
                ],
                [
                    "service_id"=> 12009,
                    "service_date"=> "1401-07-24"
                ],
                [
                    "service_id"=> 12010,
                    "service_date"=> "1401-07-24"
                ],
                [
                    "service_id"=> 12011,
                    "service_date"=> "1401-07-18"
                ],
                [
                    "service_id"=> 12025,
                    "service_date"=> "1401-07-26"
                ],
                [
                    "service_id"=> 12028,
                    "service_date"=> "1401-07-17"
                ],
                [
                    "service_id"=> 12035,
                    "service_date"=> "1401-07-27"
                ],
                [
                    "service_id"=> 12036,
                    "service_date"=> "1401-06-30"
                ],
                [
                    "service_id"=> 12037,
                    "service_date"=> "1401-07-18"
                ],
                [
                    "service_id"=> 12044,
                    "service_date"=> "1401-07-19"
                ],
                [
                    "service_id"=> 12045,
                    "service_date"=> "1401-07-25"
                ],
                [
                    "service_id"=> 12049,
                    "service_date"=> "1401-07-28"
                ],
                [
                    "service_id"=> 12051,
                    "service_date"=> "1401-07-19"
                ],
                [
                    "service_id"=> 12052,
                    "service_date"=> "1401-07-25"
                ],
                [
                    "service_id"=> 12053,
                    "service_date"=> "1401-07-25"
                ],
                [
                    "service_id"=> 12054,
                    "service_date"=> "1401-07-25"
                ],
                [
                    "service_id"=> 12055,
                    "service_date"=> "1401-07-24"
                ],
                [
                    "service_id"=> 12056,
                    "service_date"=> "1401-07-23"
                ],
                [
                    "service_id"=> 12057,
                    "service_date"=> "1401-07-23"
                ],
                [
                    "service_id"=> 12058,
                    "service_date"=> "1401-07-24"
                ],
                [
                    "service_id"=> 12059,
                    "service_date"=> "1401-07-30"
                ],
                [
                    "service_id"=> 12064,
                    "service_date"=> "1401-07-30"
                ],
                [
                    "service_id"=> 12065,
                    "service_date"=> "1401-07-30"
                ],
                [
                    "service_id"=> 12066,
                    "service_date"=> "1401-08-02"
                ],
                [
                    "service_id"=> 12067,
                    "service_date"=> "1401-07-30"
                ],
                [
                    "service_id"=> 12068,
                    "service_date"=> "1401-08-08"
                ],
                [
                    "service_id"=> 12069,
                    "service_date"=> "1401-08-07"
                ],
                [
                    "service_id"=> 12070,
                    "service_date"=> "1401-08-08"
                ],
                [
                    "service_id"=> 12071,
                    "service_date"=> "1401-08-22"
                ],
                [
                    "service_id"=> 12072,
                    "service_date"=> "1401-08-12"
                ],
                [
                    "service_id"=> 12073,
                    "service_date"=> "1401-07-30"
                ],
                [
                    "service_id"=> 12074,
                    "service_date"=> "1401-08-09"
                ],
                [
                    "service_id"=> 12075,
                    "service_date"=> "1401-08-09"
                ],
                [
                    "service_id"=> 12076,
                    "service_date"=> "1401-08-09"
                ],
                [
                    "service_id"=> 12077,
                    "service_date"=> "1401-07-30"
                ],
                [
                    "service_id"=> 12078,
                    "service_date"=> "1401-08-11"
                ],
                [
                    "service_id"=> 12079,
                    "service_date"=> "1401-08-14"
                ],
                [
                    "service_id"=> 12080,
                    "service_date"=> "1401-08-09"
                ],
                [
                    "service_id"=> 12081,
                    "service_date"=> "1401-07-30"
                ],
                [
                    "service_id"=> 12082,
                    "service_date"=> "1401-07-28"
                ],
                [
                    "service_id"=> 12083,
                    "service_date"=> "1401-08-01"
                ],
                [
                    "service_id"=> 12084,
                    "service_date"=> "1401-08-14"
                ],
                [
                    "service_id"=> 12085,
                    "service_date"=> "1401-08-10"
                ],
                [
                    "service_id"=> 12086,
                    "service_date"=> "1401-08-15"
                ],
                [
                    "service_id"=> 12087,
                    "service_date"=> "1401-08-18"
                ],
                [
                    "service_id"=> 12088,
                    "service_date"=> "1401-08-01"
                ],
                [
                    "service_id"=> 12089,
                    "service_date"=> "1401-08-18"
                ],
                [
                    "service_id"=> 12090,
                    "service_date"=> "1401-08-19"
                ],
                [
                    "service_id"=> 12091,
                    "service_date"=> "1401-08-22"
                ],
                [
                    "service_id"=> 12092,
                    "service_date"=> "1401-08-22"
                ],
                [
                    "service_id"=> 12093,
                    "service_date"=> "1401-07-30"
                ],
                [
                    "service_id"=> 12094,
                    "service_date"=> "1401-08-24"
                ],
                [
                    "service_id"=> 12095,
                    "service_date"=> "1401-08-24"
                ],
                [
                    "service_id"=> 12096,
                    "service_date"=> "1401-08-23"
                ],
                [
                    "service_id"=> 12097,
                    "service_date"=> "1401-08-24"
                ],
                [
                    "service_id"=> 12098,
                    "service_date"=> "1401-08-21"
                ],
                [
                    "service_id"=> 12099,
                    "service_date"=> "1401-08-21"
                ],
                [
                    "service_id"=> 12100,
                    "service_date"=> "1401-08-21"
                ],
                [
                    "service_id"=> 12101,
                    "service_date"=> "1401-08-23"
                ],
                [
                    "service_id"=> 12102,
                    "service_date"=> "1401-08-23"
                ],
                [
                    "service_id"=> 12103,
                    "service_date"=> "1401-08-29"
                ],
                [
                    "service_id"=> 12104,
                    "service_date"=> "1401-08-24"
                ],
                [
                    "service_id"=> 12105,
                    "service_date"=> "1401-08-30"
                ],
                [
                    "service_id"=> 12106,
                    "service_date"=> "1401-08-30"
                ],
                [
                    "service_id"=> 12107,
                    "service_date"=> "1401-08-28"
                ],
                [
                    "service_id"=> 12108,
                    "service_date"=> "1401-08-11"
                ],
                [
                    "service_id"=> 12109,
                    "service_date"=> "1401-08-29"
                ],
                [
                    "service_id"=> 12110,
                    "service_date"=> "1401-08-22"
                ],
                [
                    "service_id"=> 12111,
                    "service_date"=> "1401-08-29"
                ],
                [
                    "service_id"=> 12112,
                    "service_date"=> "1401-09-05"
                ],
                [
                    "service_id"=> 12113,
                    "service_date"=> "1401-09-07"
                ],
                [
                    "service_id"=> 12114,
                    "service_date"=> "1401-09-06"
                ],
                [
                    "service_id"=> 12115,
                    "service_date"=> "1401-09-01"
                ],
                [
                    "service_id"=> 12116,
                    "service_date"=> "1401-08-29"
                ],
                [
                    "service_id"=> 12117,
                    "service_date"=> "1401-09-02"
                ],
                [
                    "service_id"=> 12118,
                    "service_date"=> "1401-09-05"
                ],
                [
                    "service_id"=> 12119,
                    "service_date"=> "1401-07-30"
                ],
                [
                    "service_id"=> 12120,
                    "service_date"=> "1401-09-07"
                ],
                [
                    "service_id"=> 12121,
                    "service_date"=> "1401-09-07"
                ],
                [
                    "service_id"=> 12122,
                    "service_date"=> "1401-09-09"
                ],
                [
                    "service_id"=> 12123,
                    "service_date"=> "1401-09-07"
                ],
                [
                    "service_id"=> 12124,
                    "service_date"=> "1401-09-08"
                ],
                [
                    "service_id"=> 12125,
                    "service_date"=> "1401-09-14"
                ],
                [
                    "service_id"=> 12126,
                    "service_date"=> "1401-09-13"
                ],
                [
                    "service_id"=> 12127,
                    "service_date"=> "1401-09-08"
                ],
                [
                    "service_id"=> 12128,
                    "service_date"=> "1401-09-12"
                ],
                [
                    "service_id"=> 12129,
                    "service_date"=> "1401-09-12"
                ],
                [
                    "service_id"=> 12131,
                    "service_date"=> "1401-09-14"
                ],
                [
                    "service_id"=> 12132,
                    "service_date"=> "1401-09-07"
                ],
                [
                    "service_id"=> 12133,
                    "service_date"=> "1401-09-09"
                ],
                [
                    "service_id"=> 12134,
                    "service_date"=> "1401-09-06"
                ],
                [
                    "service_id"=> 12135,
                    "service_date"=> "1401-09-12"
                ],
                [
                    "service_id"=> 12136,
                    "service_date"=> "1401-09-16"
                ],
                [
                    "service_id"=> 12137,
                    "service_date"=> "1401-09-20"
                ],
                [
                    "service_id"=> 12138,
                    "service_date"=> "1401-09-23"
                ],
                [
                    "service_id"=> 12139,
                    "service_date"=> "1401-09-23"
                ],
                [
                    "service_id"=> 12140,
                    "service_date"=> "1401-08-18"
                ],
                [
                    "service_id"=> 12141,
                    "service_date"=> "1401-09-26"
                ],
                [
                    "service_id"=> 12142,
                    "service_date"=> "1401-09-21"
                ],
                [
                    "service_id"=> 12143,
                    "service_date"=> "1401-09-28"
                ],
                [
                    "service_id"=> 12144,
                    "service_date"=> "1401-09-05"
                ],
                [
                    "service_id"=> 12145,
                    "service_date"=> "1401-09-28"
                ],
                [
                    "service_id"=> 12146,
                    "service_date"=> "1401-09-28"
                ],
                [
                    "service_id"=> 12147,
                    "service_date"=> "1401-09-27"
                ],
                [
                    "service_id"=> 12148,
                    "service_date"=> "1401-09-26"
                ],
                [
                    "service_id"=> 12149,
                    "service_date"=> "1401-09-30"
                ],
                [
                    "service_id"=> 12150,
                    "service_date"=> "1401-09-30"
                ],
                [
                    "service_id"=> 12151,
                    "service_date"=> "1401-09-29"
                ],
                [
                    "service_id"=> 12152,
                    "service_date"=> "1401-09-29"
                ],
                [
                    "service_id"=> 12153,
                    "service_date"=> "1401-10-05"
                ],
                [
                    "service_id"=> 12154,
                    "service_date"=> "1401-10-05"
                ],
                [
                    "service_id"=> 12155,
                    "service_date"=> "1401-09-15"
                ],
                [
                    "service_id"=> 12156,
                    "service_date"=> "1401-09-30"
                ],
                [
                    "service_id"=> 12157,
                    "service_date"=> "1401-10-30"
                ],
                [
                    "service_id"=> 12158,
                    "service_date"=> "1401-10-10"
                ],
                [
                    "service_id"=> 12159,
                    "service_date"=> "1401-10-10"
                ],
                [
                    "service_id"=> 12160,
                    "service_date"=> "1401-10-10"
                ],
                [
                    "service_id"=> 12161,
                    "service_date"=> "1401-09-21"
                ],
                [
                    "service_id"=> 12164,
                    "service_date"=> "1401-10-01"
                ],
                [
                    "service_id"=> 12165,
                    "service_date"=> "1401-10-10"
                ],
                [
                    "service_id"=> 12166,
                    "service_date"=> "1401-10-10"
                ],
                [
                    "service_id"=> 12167,
                    "service_date"=> "1401-09-30"
                ],
                [
                    "service_id"=> 12168,
                    "service_date"=> "1401-10-12"
                ],
                [
                    "service_id"=> 12169,
                    "service_date"=> "1401-10-11"
                ],
                [
                    "service_id"=> 12170,
                    "service_date"=> "1401-10-14"
                ],
                [
                    "service_id"=> 12171,
                    "service_date"=> "1401-10-13"
                ],
                [
                    "service_id"=> 12172,
                    "service_date"=> "1401-10-15"
                ],
                [
                    "service_id"=> 12174,
                    "service_date"=> "1401-10-18"
                ],
                [
                    "service_id"=> 12175,
                    "service_date"=> "1401-10-20"
                ],
                [
                    "service_id"=> 12176,
                    "service_date"=> "1401-10-15"
                ],
                [
                    "service_id"=> 12177,
                    "service_date"=> "1401-10-18"
                ],
                [
                    "service_id"=> 12178,
                    "service_date"=> "1401-10-22"
                ],
                [
                    "service_id"=> 12179,
                    "service_date"=> "1401-10-24"
                ],
                [
                    "service_id"=> 12180,
                    "service_date"=> "1401-10-24"
                ],
                [
                    "service_id"=> 12181,
                    "service_date"=> "1401-10-24"
                ],
                [
                    "service_id"=> 12182,
                    "service_date"=> "1401-10-25"
                ],
                [
                    "service_id"=> 12183,
                    "service_date"=> "1401-10-25"
                ],
                [
                    "service_id"=> 12184,
                    "service_date"=> "1401-10-24"
                ],
                [
                    "service_id"=> 12185,
                    "service_date"=> "1401-10-19"
                ],
                [
                    "service_id"=> 12188,
                    "service_date"=> "1401-10-26"
                ],
                [
                    "service_id"=> 12189,
                    "service_date"=> "1401-10-25"
                ],
                [
                    "service_id"=> 12190,
                    "service_date"=> "1401-10-29"
                ],
                [
                    "service_id"=> 12191,
                    "service_date"=> "1401-11-01"
                ],
                [
                    "service_id"=> 12192,
                    "service_date"=> "1401-10-28"
                ],
                [
                    "service_id"=> 12193,
                    "service_date"=> "1401-11-01"
                ],
                [
                    "service_id"=> 12194,
                    "service_date"=> "1401-10-29"
                ],
                [
                    "service_id"=> 12195,
                    "service_date"=> "1401-10-28"
                ],
                [
                    "service_id"=> 12196,
                    "service_date"=> "1401-10-28"
                ],
                [
                    "service_id"=> 12199,
                    "service_date"=> "1401-10-14"
                ],
                [
                    "service_id"=> 12200,
                    "service_date"=> "1401-10-29"
                ],
                [
                    "service_id"=> 12201,
                    "service_date"=> "1401-10-29"
                ],
                [
                    "service_id"=> 11605,
                    "service_date"=> "1400-12-24"
                ],
                [
                    "service_id"=> 11606,
                    "service_date"=> "1401-01-15"
                ],
                [
                    "service_id"=> 11607,
                    "service_date"=> "1401-01-16"
                ],
                [
                    "service_id"=> 11608,
                    "service_date"=> "1401-01-16"
                ],
                [
                    "service_id"=> 11609,
                    "service_date"=> "1401-01-15"
                ],
                [
                    "service_id"=> 11610,
                    "service_date"=> "1401-01-17"
                ],
                [
                    "service_id"=> 11611,
                    "service_date"=> "1400-12-22"
                ],
                [
                    "service_id"=> 11612,
                    "service_date"=> "1400-12-23"
                ],
                [
                    "service_id"=> 11613,
                    "service_date"=> "1401-01-15"
                ],
                [
                    "service_id"=> 11614,
                    "service_date"=> "1401-01-17"
                ],
                [
                    "service_id"=> 11615,
                    "service_date"=> "1401-01-20"
                ],
                [
                    "service_id"=> 11616,
                    "service_date"=> "1401-01-20"
                ],
                [
                    "service_id"=> 11617,
                    "service_date"=> "1400-12-24"
                ],
                [
                    "service_id"=> 11618,
                    "service_date"=> "1401-01-17"
                ],
                [
                    "service_id"=> 11619,
                    "service_date"=> "1401-01-18"
                ],
                [
                    "service_id"=> 11620,
                    "service_date"=> "1401-01-21"
                ],
                [
                    "service_id"=> 11621,
                    "service_date"=> "1401-01-21"
                ],
                [
                    "service_id"=> 11622,
                    "service_date"=> "1400-12-26"
                ],
                [
                    "service_id"=> 11623,
                    "service_date"=> "1401-01-20"
                ],
                [
                    "service_id"=> 11624,
                    "service_date"=> "1401-01-21"
                ],
                [
                    "service_id"=> 11625,
                    "service_date"=> "1401-01-22"
                ],
                [
                    "service_id"=> 11626,
                    "service_date"=> "1401-01-21"
                ],
                [
                    "service_id"=> 11627,
                    "service_date"=> "1401-01-22"
                ],
                [
                    "service_id"=> 11628,
                    "service_date"=> "1401-01-23"
                ],
                [
                    "service_id"=> 11629,
                    "service_date"=> "1401-01-22"
                ],
                [
                    "service_id"=> 11630,
                    "service_date"=> "1401-01-23"
                ],
                [
                    "service_id"=> 11631,
                    "service_date"=> "1401-01-24"
                ],
                [
                    "service_id"=> 11632,
                    "service_date"=> "1401-01-27"
                ],
                [
                    "service_id"=> 11633,
                    "service_date"=> "1401-01-22"
                ],
                [
                    "service_id"=> 11634,
                    "service_date"=> "1401-01-28"
                ],
                [
                    "service_id"=> 11635,
                    "service_date"=> "1401-01-15"
                ],
                [
                    "service_id"=> 11636,
                    "service_date"=> "1401-01-27"
                ],
                [
                    "service_id"=> 11637,
                    "service_date"=> "1401-01-24"
                ],
                [
                    "service_id"=> 11638,
                    "service_date"=> "1401-01-21"
                ],
                [
                    "service_id"=> 11639,
                    "service_date"=> "1401-01-28"
                ],
                [
                    "service_id"=> 11640,
                    "service_date"=> "1401-01-27"
                ],
                [
                    "service_id"=> 11641,
                    "service_date"=> "1401-01-27"
                ],
                [
                    "service_id"=> 11642,
                    "service_date"=> "1401-01-24"
                ],
                [
                    "service_id"=> 11643,
                    "service_date"=> "1401-01-24"
                ],
                [
                    "service_id"=> 11644,
                    "service_date"=> "1401-01-24"
                ],
                [
                    "service_id"=> 11645,
                    "service_date"=> "1401-01-30"
                ],
                [
                    "service_id"=> 11646,
                    "service_date"=> "1401-01-29"
                ],
                [
                    "service_id"=> 11647,
                    "service_date"=> "1401-01-31"
                ],
                [
                    "service_id"=> 11648,
                    "service_date"=> "1401-01-29"
                ],
                [
                    "service_id"=> 11649,
                    "service_date"=> "1401-01-31"
                ],
                [
                    "service_id"=> 11650,
                    "service_date"=> "1401-01-30"
                ],
                [
                    "service_id"=> 11651,
                    "service_date"=> "1401-01-31"
                ],
                [
                    "service_id"=> 11652,
                    "service_date"=> "1401-01-22"
                ],
                [
                    "service_id"=> 11653,
                    "service_date"=> "1401-01-31"
                ],
                [
                    "service_id"=> 11654,
                    "service_date"=> "1401-01-30"
                ],
                [
                    "service_id"=> 11655,
                    "service_date"=> "1401-01-24"
                ],
                [
                    "service_id"=> 11656,
                    "service_date"=> "1401-01-31"
                ],
                [
                    "service_id"=> 11657,
                    "service_date"=> "1401-01-31"
                ],
                [
                    "service_id"=> 11658,
                    "service_date"=> "1401-01-30"
                ],
                [
                    "service_id"=> 11659,
                    "service_date"=> "1401-01-31"
                ],
                [
                    "service_id"=> 11660,
                    "service_date"=> "1401-01-31"
                ],
                [
                    "service_id"=> 11661,
                    "service_date"=> "1401-01-28"
                ],
                [
                    "service_id"=> 11662,
                    "service_date"=> "1401-02-10"
                ],
                [
                    "service_id"=> 11663,
                    "service_date"=> "1401-02-08"
                ],
                [
                    "service_id"=> 11664,
                    "service_date"=> "1401-01-30"
                ],
                [
                    "service_id"=> 11665,
                    "service_date"=> "1401-02-10"
                ],
                [
                    "service_id"=> 11666,
                    "service_date"=> "1401-02-11"
                ],
                [
                    "service_id"=> 11667,
                    "service_date"=> "1401-02-11"
                ],
                [
                    "service_id"=> 11668,
                    "service_date"=> "1401-02-10"
                ],
                [
                    "service_id"=> 11669,
                    "service_date"=> "1401-02-10"
                ],
                [
                    "service_id"=> 11670,
                    "service_date"=> "1401-01-30"
                ],
                [
                    "service_id"=> 11671,
                    "service_date"=> "1401-02-11"
                ],
                [
                    "service_id"=> 11672,
                    "service_date"=> "1401-02-11"
                ],
                [
                    "service_id"=> 11673,
                    "service_date"=> "1401-01-28"
                ],
                [
                    "service_id"=> 11674,
                    "service_date"=> "1401-02-11"
                ],
                [
                    "service_id"=> 11675,
                    "service_date"=> "1401-02-12"
                ],
                [
                    "service_id"=> 11676,
                    "service_date"=> "1401-01-31"
                ],
                [
                    "service_id"=> 11677,
                    "service_date"=> "1401-02-11"
                ],
                [
                    "service_id"=> 11678,
                    "service_date"=> "1401-02-11"
                ],
                [
                    "service_id"=> 11679,
                    "service_date"=> "1401-01-30"
                ],
                [
                    "service_id"=> 11680,
                    "service_date"=> "1401-02-20"
                ],
                [
                    "service_id"=> 11681,
                    "service_date"=> "1401-02-26"
                ],
                [
                    "service_id"=> 11682,
                    "service_date"=> "1401-02-31"
                ],
                [
                    "service_id"=> 11683,
                    "service_date"=> "1401-03-04"
                ],
                [
                    "service_id"=> 11684,
                    "service_date"=> "1401-02-31"
                ],
                [
                    "service_id"=> 11685,
                    "service_date"=> "1401-03-01"
                ],
                [
                    "service_id"=> 11686,
                    "service_date"=> "1401-02-29"
                ],
                [
                    "service_id"=> 11687,
                    "service_date"=> "1401-03-12"
                ],
                [
                    "service_id"=> 11688,
                    "service_date"=> "1401-03-12"
                ],
                [
                    "service_id"=> 11689,
                    "service_date"=> "1401-01-31"
                ],
                [
                    "service_id"=> 11690,
                    "service_date"=> "1401-03-17"
                ],
                [
                    "service_id"=> 11691,
                    "service_date"=> "1401-03-17"
                ],
                [
                    "service_id"=> 11692,
                    "service_date"=> "1401-03-18"
                ],
                [
                    "service_id"=> 11693,
                    "service_date"=> "1401-03-21"
                ],
                [
                    "service_id"=> 11694,
                    "service_date"=> "1401-03-23"
                ],
                [
                    "service_id"=> 11695,
                    "service_date"=> "1401-03-23"
                ],
                [
                    "service_id"=> 11696,
                    "service_date"=> "1401-03-22"
                ],
                [
                    "service_id"=> 11697,
                    "service_date"=> "1401-01-31"
                ],
                [
                    "service_id"=> 11698,
                    "service_date"=> "1401-03-25"
                ],
                [
                    "service_id"=> 11699,
                    "service_date"=> "1401-03-22"
                ],
                [
                    "service_id"=> 11700,
                    "service_date"=> "1401-03-23"
                ],
                [
                    "service_id"=> 11701,
                    "service_date"=> "1401-03-30"
                ],
                [
                    "service_id"=> 11704,
                    "service_date"=> "1401-03-30"
                ],
                [
                    "service_id"=> 11705,
                    "service_date"=> "1401-03-31"
                ],
                [
                    "service_id"=> 11706,
                    "service_date"=> "1401-03-31"
                ],
                [
                    "service_id"=> 11707,
                    "service_date"=> "1401-04-06"
                ],
                [
                    "service_id"=> 11708,
                    "service_date"=> "1401-04-05"
                ],
                [
                    "service_id"=> 11709,
                    "service_date"=> "1401-04-06"
                ],
                [
                    "service_id"=> 11710,
                    "service_date"=> "1401-04-07"
                ],
                [
                    "service_id"=> 11711,
                    "service_date"=> "1401-04-01"
                ],
                [
                    "service_id"=> 11712,
                    "service_date"=> "1401-04-08"
                ],
                [
                    "service_id"=> 11713,
                    "service_date"=> "1401-04-08"
                ],
                [
                    "service_id"=> 11714,
                    "service_date"=> "1401-04-08"
                ],
                [
                    "service_id"=> 11715,
                    "service_date"=> "1401-03-29"
                ],
                [
                    "service_id"=> 11716,
                    "service_date"=> "1401-04-12"
                ],
                [
                    "service_id"=> 11717,
                    "service_date"=> "1401-04-13"
                ],
                [
                    "service_id"=> 11718,
                    "service_date"=> "1401-04-15"
                ],
                [
                    "service_id"=> 11719,
                    "service_date"=> "1401-04-11"
                ],
                [
                    "service_id"=> 11720,
                    "service_date"=> "1401-04-11"
                ],
                [
                    "service_id"=> 11721,
                    "service_date"=> "1401-04-14"
                ],
                [
                    "service_id"=> 11722,
                    "service_date"=> "1401-04-14"
                ],
                [
                    "service_id"=> 11723,
                    "service_date"=> "1401-04-15"
                ],
                [
                    "service_id"=> 11724,
                    "service_date"=> "1401-04-18"
                ],
                [
                    "service_id"=> 11725,
                    "service_date"=> "1401-04-15"
                ],
                [
                    "service_id"=> 11726,
                    "service_date"=> "1401-04-20"
                ],
                [
                    "service_id"=> 11727,
                    "service_date"=> "1401-04-22"
                ],
                [
                    "service_id"=> 11728,
                    "service_date"=> "1401-04-21"
                ],
                [
                    "service_id"=> 11729,
                    "service_date"=> "1401-04-20"
                ],
                [
                    "service_id"=> 11730,
                    "service_date"=> "1401-04-22"
                ],
                [
                    "service_id"=> 11731,
                    "service_date"=> "1401-03-30"
                ],
                [
                    "service_id"=> 11732,
                    "service_date"=> "1401-04-15"
                ],
                [
                    "service_id"=> 11733,
                    "service_date"=> "1401-04-22"
                ],
                [
                    "service_id"=> 11734,
                    "service_date"=> "1401-04-21"
                ],
                [
                    "service_id"=> 11735,
                    "service_date"=> "1401-04-25"
                ],
                [
                    "service_id"=> 11736,
                    "service_date"=> "1401-04-28"
                ],
                [
                    "service_id"=> 11737,
                    "service_date"=> "1401-04-23"
                ],
                [
                    "service_id"=> 11738,
                    "service_date"=> "1401-04-25"
                ],
                [
                    "service_id"=> 11739,
                    "service_date"=> "1401-04-26"
                ],
                [
                    "service_id"=> 11740,
                    "service_date"=> "1401-04-28"
                ],
                [
                    "service_id"=> 11741,
                    "service_date"=> "1401-05-15"
                ],
                [
                    "service_id"=> 11742,
                    "service_date"=> "1401-04-28"
                ],
                [
                    "service_id"=> 11743,
                    "service_date"=> "1401-04-30"
                ],
                [
                    "service_id"=> 11744,
                    "service_date"=> "1401-04-30"
                ],
                [
                    "service_id"=> 11745,
                    "service_date"=> "1401-04-29"
                ],
                [
                    "service_id"=> 11746,
                    "service_date"=> "1401-05-01"
                ],
                [
                    "service_id"=> 11747,
                    "service_date"=> "1401-04-29"
                ],
                [
                    "service_id"=> 11748,
                    "service_date"=> "1401-04-31"
                ],
                [
                    "service_id"=> 11749,
                    "service_date"=> "1401-05-04"
                ],
                [
                    "service_id"=> 11750,
                    "service_date"=> "1401-05-03"
                ],
                [
                    "service_id"=> 11751,
                    "service_date"=> "1401-04-29"
                ],
                [
                    "service_id"=> 11752,
                    "service_date"=> "1401-04-29"
                ],
                [
                    "service_id"=> 11753,
                    "service_date"=> "1401-05-01"
                ],
                [
                    "service_id"=> 11754,
                    "service_date"=> "1401-04-28"
                ],
                [
                    "service_id"=> 11755,
                    "service_date"=> "1401-04-25"
                ],
                [
                    "service_id"=> 11756,
                    "service_date"=> "1401-04-20"
                ],
                [
                    "service_id"=> 11757,
                    "service_date"=> "1401-05-02"
                ],
                [
                    "service_id"=> 11758,
                    "service_date"=> "1401-05-03"
                ],
                [
                    "service_id"=> 11759,
                    "service_date"=> "1401-05-05"
                ],
                [
                    "service_id"=> 11760,
                    "service_date"=> "1401-05-05"
                ],
                [
                    "service_id"=> 11761,
                    "service_date"=> "1401-05-06"
                ],
                [
                    "service_id"=> 11762,
                    "service_date"=> "1401-05-09"
                ],
                [
                    "service_id"=> 11763,
                    "service_date"=> "1401-04-26"
                ],
                [
                    "service_id"=> 11765,
                    "service_date"=> "1401-04-22"
                ],
                [
                    "service_id"=> 11766,
                    "service_date"=> "1401-05-04"
                ],
                [
                    "service_id"=> 11767,
                    "service_date"=> "1401-05-06"
                ],
                [
                    "service_id"=> 11768,
                    "service_date"=> "1401-05-04"
                ],
                [
                    "service_id"=> 11769,
                    "service_date"=> "1401-05-06"
                ],
                [
                    "service_id"=> 11770,
                    "service_date"=> "1401-05-08"
                ],
                [
                    "service_id"=> 11771,
                    "service_date"=> "1401-04-26"
                ],
                [
                    "service_id"=> 11772,
                    "service_date"=> "1401-05-13"
                ],
                [
                    "service_id"=> 11773,
                    "service_date"=> "1401-03-24"
                ],
                [
                    "service_id"=> 11774,
                    "service_date"=> "1401-05-05"
                ],
                [
                    "service_id"=> 11775,
                    "service_date"=> "1401-05-06"
                ],
                [
                    "service_id"=> 11776,
                    "service_date"=> "1401-04-29"
                ],
                [
                    "service_id"=> 11777,
                    "service_date"=> "1401-05-11"
                ],
                [
                    "service_id"=> 11778,
                    "service_date"=> "1401-05-06"
                ],
                [
                    "service_id"=> 11779,
                    "service_date"=> "1401-05-11"
                ],
                [
                    "service_id"=> 11780,
                    "service_date"=> "1401-05-15"
                ],
                [
                    "service_id"=> 11781,
                    "service_date"=> "1401-05-08"
                ],
                [
                    "service_id"=> 11782,
                    "service_date"=> "1401-05-15"
                ],
                [
                    "service_id"=> 11783,
                    "service_date"=> "1401-05-08"
                ],
                [
                    "service_id"=> 11784,
                    "service_date"=> "1401-04-22"
                ],
                [
                    "service_id"=> 11785,
                    "service_date"=> "1401-05-18"
                ],
                [
                    "service_id"=> 11786,
                    "service_date"=> "1401-04-25"
                ],
                [
                    "service_id"=> 11787,
                    "service_date"=> "1401-05-19"
                ],
                [
                    "service_id"=> 11788,
                    "service_date"=> "1401-05-20"
                ],
                [
                    "service_id"=> 11790,
                    "service_date"=> "1401-05-19"
                ],
                [
                    "service_id"=> 11791,
                    "service_date"=> "1401-05-13"
                ],
                [
                    "service_id"=> 11792,
                    "service_date"=> "1401-05-12"
                ],
                [
                    "service_id"=> 11794,
                    "service_date"=> "1401-05-19"
                ],
                [
                    "service_id"=> 11795,
                    "service_date"=> "1401-05-23"
                ],
                [
                    "service_id"=> 11796,
                    "service_date"=> "1401-05-12"
                ],
                [
                    "service_id"=> 11797,
                    "service_date"=> "1401-05-24"
                ],
                [
                    "service_id"=> 11798,
                    "service_date"=> "1401-05-22"
                ],
                [
                    "service_id"=> 11799,
                    "service_date"=> "1401-03-24"
                ],
                [
                    "service_id"=> 11800,
                    "service_date"=> "1401-05-22"
                ],
                [
                    "service_id"=> 11801,
                    "service_date"=> "1401-05-23"
                ],
                [
                    "service_id"=> 11802,
                    "service_date"=> "1401-05-25"
                ],
                [
                    "service_id"=> 11803,
                    "service_date"=> "1401-05-18"
                ],
                [
                    "service_id"=> 11804,
                    "service_date"=> "1401-05-26"
                ],
                [
                    "service_id"=> 11805,
                    "service_date"=> "1401-05-23"
                ],
                [
                    "service_id"=> 11806,
                    "service_date"=> "1401-05-26"
                ],
                [
                    "service_id"=> 11807,
                    "service_date"=> "1401-05-29"
                ],
                [
                    "service_id"=> 11808,
                    "service_date"=> "1401-05-24"
                ],
                [
                    "service_id"=> 11809,
                    "service_date"=> "1401-05-24"
                ],
                [
                    "service_id"=> 11810,
                    "service_date"=> "1401-05-27"
                ],
                [
                    "service_id"=> 11811,
                    "service_date"=> "1401-05-26"
                ],
                [
                    "service_id"=> 11812,
                    "service_date"=> "1401-05-31"
                ],
                [
                    "service_id"=> 11813,
                    "service_date"=> "1401-05-30"
                ],
                [
                    "service_id"=> 11814,
                    "service_date"=> "1401-05-31"
                ],
                [
                    "service_id"=> 11815,
                    "service_date"=> "1401-05-31"
                ],
                [
                    "service_id"=> 11816,
                    "service_date"=> "1401-05-31"
                ],
                [
                    "service_id"=> 11817,
                    "service_date"=> "1401-06-01"
                ],
                [
                    "service_id"=> 11818,
                    "service_date"=> "1401-05-31"
                ],
                [
                    "service_id"=> 11819,
                    "service_date"=> "1401-05-30"
                ],
                [
                    "service_id"=> 11820,
                    "service_date"=> "1401-05-30"
                ],
                [
                    "service_id"=> 11821,
                    "service_date"=> "1401-05-29"
                ],
                [
                    "service_id"=> 11822,
                    "service_date"=> "1401-05-30"
                ],
                [
                    "service_id"=> 11823,
                    "service_date"=> "1401-06-02"
                ],
                [
                    "service_id"=> 11824,
                    "service_date"=> "1401-05-29"
                ],
                [
                    "service_id"=> 11825,
                    "service_date"=> "1401-05-24"
                ],
                [
                    "service_id"=> 11826,
                    "service_date"=> "1401-05-27"
                ],
                [
                    "service_id"=> 11827,
                    "service_date"=> "1401-05-30"
                ],
                [
                    "service_id"=> 11828,
                    "service_date"=> "1401-05-27"
                ],
                [
                    "service_id"=> 11829,
                    "service_date"=> "1401-05-26"
                ],
                [
                    "service_id"=> 11830,
                    "service_date"=> "1401-05-29"
                ],
                [
                    "service_id"=> 11831,
                    "service_date"=> "1401-05-30"
                ],
                [
                    "service_id"=> 11832,
                    "service_date"=> "1401-05-24"
                ],
                [
                    "service_id"=> 11833,
                    "service_date"=> "1401-05-30"
                ],
                [
                    "service_id"=> 11834,
                    "service_date"=> "1401-05-25"
                ],
                [
                    "service_id"=> 11835,
                    "service_date"=> "1401-06-06"
                ],
                [
                    "service_id"=> 11836,
                    "service_date"=> "1401-05-01"
                ],
                [
                    "service_id"=> 11837,
                    "service_date"=> "1401-05-24"
                ],
                [
                    "service_id"=> 11838,
                    "service_date"=> "1401-05-31"
                ],
                [
                    "service_id"=> 11839,
                    "service_date"=> "1401-06-09"
                ],
                [
                    "service_id"=> 11840,
                    "service_date"=> "1401-05-31"
                ],
                [
                    "service_id"=> 11841,
                    "service_date"=> "1401-05-30"
                ],
                [
                    "service_id"=> 11842,
                    "service_date"=> "1401-06-09"
                ],
                [
                    "service_id"=> 11843,
                    "service_date"=> "1401-06-09"
                ],
                [
                    "service_id"=> 11844,
                    "service_date"=> "1401-06-10"
                ],
                [
                    "service_id"=> 11845,
                    "service_date"=> "1401-05-30"
                ],
                [
                    "service_id"=> 11846,
                    "service_date"=> "1401-06-01"
                ],
                [
                    "service_id"=> 11847,
                    "service_date"=> "1401-05-31"
                ],
                [
                    "service_id"=> 11848,
                    "service_date"=> "1401-06-01"
                ],
                [
                    "service_id"=> 11849,
                    "service_date"=> "1401-05-31"
                ],
                [
                    "service_id"=> 11850,
                    "service_date"=> "1401-06-12"
                ],
                [
                    "service_id"=> 11851,
                    "service_date"=> "1401-06-12"
                ],
                [
                    "service_id"=> 11852,
                    "service_date"=> "1401-06-15"
                ],
                [
                    "service_id"=> 11853,
                    "service_date"=> "1401-06-14"
                ],
                [
                    "service_id"=> 11854,
                    "service_date"=> "1401-08-11"
                ],
                [
                    "service_id"=> 11855,
                    "service_date"=> "1401-06-19"
                ],
                [
                    "service_id"=> 11856,
                    "service_date"=> "1401-06-13"
                ],
                [
                    "service_id"=> 11857,
                    "service_date"=> "1401-06-20"
                ],
                [
                    "service_id"=> 11858,
                    "service_date"=> "1401-06-22"
                ],
                [
                    "service_id"=> 11859,
                    "service_date"=> "1401-06-23"
                ],
                [
                    "service_id"=> 11860,
                    "service_date"=> "1401-06-23"
                ],
                [
                    "service_id"=> 11861,
                    "service_date"=> "1401-06-28"
                ],
                [
                    "service_id"=> 11862,
                    "service_date"=> "1401-06-28"
                ],
                [
                    "service_id"=> 11864,
                    "service_date"=> "1401-06-29"
                ],
                [
                    "service_id"=> 11865,
                    "service_date"=> "1401-06-29"
                ],
                [
                    "service_id"=> 11866,
                    "service_date"=> "1401-06-23"
                ],
                [
                    "service_id"=> 11867,
                    "service_date"=> "1401-06-30"
                ],
                [
                    "service_id"=> 11868,
                    "service_date"=> "1401-06-25"
                ]
            ],
            "it_takhfif"=>[
                [
                    "service_id"=> 71,
                    "service_date"=> "1401-01-28"
                ],
                [
                    "service_id"=> 72,
                    "service_date"=> "1401-01-28"
                ],
                [
                    "service_id"=> 73,
                    "service_date"=> "1401-01-24"
                ],
                [
                    "service_id"=> 74,
                    "service_date"=> "1400-12-20"
                ],
                [
                    "service_id"=> 75,
                    "service_date"=> "1401-01-25"
                ],
                [
                    "service_id"=> 76,
                    "service_date"=> "1401-02-10"
                ],
                [
                    "service_id"=> 77,
                    "service_date"=> "1401-02-28"
                ],
                [
                    "service_id"=> 78,
                    "service_date"=> "1401-02-20"
                ],
                [
                    "service_id"=> 79,
                    "service_date"=> "1401-02-31"
                ],
                [
                    "service_id"=> 80,
                    "service_date"=> "1401-03-25"
                ],
                [
                    "service_id"=> 81,
                    "service_date"=> "1401-03-19"
                ],
                [
                    "service_id"=> 82,
                    "service_date"=> "1401-03-22"
                ],
                [
                    "service_id"=> 83,
                    "service_date"=> "1401-03-24"
                ],
                [
                    "service_id"=> 84,
                    "service_date"=> "1401-03-22"
                ],
                [
                    "service_id"=> 85,
                    "service_date"=> "1401-03-31"
                ],
                [
                    "service_id"=> 86,
                    "service_date"=> "1401-03-12"
                ],
                [
                    "service_id"=> 87,
                    "service_date"=> "1410-03-24"
                ],
                [
                    "service_id"=> 88,
                    "service_date"=> "1401-03-30"
                ],
                [
                    "service_id"=> 90,
                    "service_date"=> "1401-04-26"
                ],
                [
                    "service_id"=> 91,
                    "service_date"=> "1401-04-15"
                ],
                [
                    "service_id"=> 92,
                    "service_date"=> "1401-03-24"
                ],
                [
                    "service_id"=> 93,
                    "service_date"=> "1401-03-24"
                ],
                [
                    "service_id"=> 94,
                    "service_date"=> "1401-04-25"
                ],
                [
                    "service_id"=> 95,
                    "service_date"=> "1401-04-22"
                ],
                [
                    "service_id"=> 96,
                    "service_date"=> "1401-06-29"
                ],
                [
                    "service_id"=> 97,
                    "service_date"=> "1401-06-21"
                ],
                [
                    "service_id"=> 102,
                    "service_date"=> "1401-08-09"
                ],
                [
                    "service_id"=> 103,
                    "service_date"=> "1401-08-21"
                ],
                [
                    "service_id"=> 104,
                    "service_date"=> "1401-08-28"
                ],
                [
                    "service_id"=> 106,
                    "service_date"=> "1401-08-29"
                ],
                [
                    "service_id"=> 107,
                    "service_date"=> "1401-08-30"
                ],
                [
                    "service_id"=> 108,
                    "service_date"=> "1401-03-24"
                ],
                [
                    "service_id"=> 111,
                    "service_date"=> "1401-08-28"
                ],
                [
                    "service_id"=> 112,
                    "service_date"=> "1401-09-05"
                ],
                [
                    "service_id"=> 113,
                    "service_date"=> "1401-10-18"
                ]
            ],
            "banner"=>[
                [
                    "service_id"=> 962,
                    "service_date"=> "1400-12-16"
                ],
                [
                    "service_id"=> 966,
                    "service_date"=> "1400-12-25"
                ],
                [
                    "service_id"=> 969,
                    "service_date"=> "1400-12-21"
                ],
                [
                    "service_id"=> 968,
                    "service_date"=> "1400-12-23"
                ],
                [
                    "service_id"=> 967,
                    "service_date"=> "1400-12-24"
                ],
                [
                    "service_id"=> 963,
                    "service_date"=> "1400-12-14"
                ],
                [
                    "service_id"=> 970,
                    "service_date"=> "1400-12-23"
                ],
                [
                    "service_id"=> 971,
                    "service_date"=> "1400-12-19"
                ],
                [
                    "service_id"=> 973,
                    "service_date"=> "1400-12-22"
                ],
                [
                    "service_id"=> 975,
                    "service_date"=> "1401-01-22"
                ],
                [
                    "service_id"=> 976,
                    "service_date"=> "1401-01-24"
                ],
                [
                    "service_id"=> 977,
                    "service_date"=> "1400-12-20"
                ],
                [
                    "service_id"=> 974,
                    "service_date"=> "1401-01-25"
                ],
                [
                    "service_id"=> 972,
                    "service_date"=> "1401-01-17"
                ],
                [
                    "service_id"=> 979,
                    "service_date"=> "1401-01-20"
                ],
                [
                    "service_id"=> 978,
                    "service_date"=> "1401-01-31"
                ],
                [
                    "service_id"=> 980,
                    "service_date"=> "1401-02-27"
                ],
                [
                    "service_id"=> 982,
                    "service_date"=> "1401-01-31"
                ],
                [
                    "service_id"=> 983,
                    "service_date"=> "1401-02-28"
                ],
                [
                    "service_id"=> 986,
                    "service_date"=> "1401-02-10"
                ],
                [
                    "service_id"=> 987,
                    "service_date"=> "1401-03-25"
                ],
                [
                    "service_id"=> 981,
                    "service_date"=> "1401-02-28"
                ],
                [
                    "service_id"=> 988,
                    "service_date"=> "1401-03-24"
                ],
                [
                    "service_id"=> 932,
                    "service_date"=> "1401-03-26"
                ],
                [
                    "service_id"=> 989,
                    "service_date"=> "1401-03-31"
                ],
                [
                    "service_id"=> 985,
                    "service_date"=> "1401-02-31"
                ],
                [
                    "service_id"=> 990,
                    "service_date"=> "1401-03-31"
                ],
                [
                    "service_id"=> 991,
                    "service_date"=> "1401-03-30"
                ],
                [
                    "service_id"=> 992,
                    "service_date"=> "1401-04-21"
                ],
                [
                    "service_id"=> 984,
                    "service_date"=> "1401-02-29"
                ],
                [
                    "service_id"=> 994,
                    "service_date"=> "1401-04-16"
                ],
                [
                    "service_id"=> 993,
                    "service_date"=> "1401-04-26"
                ],
                [
                    "service_id"=> 996,
                    "service_date"=> "1401-05-06"
                ],
                [
                    "service_id"=> 997,
                    "service_date"=> "1401-04-29"
                ],
                [
                    "service_id"=> 998,
                    "service_date"=> "1401-04-16"
                ],
                [
                    "service_id"=> 1003,
                    "service_date"=> "1401-05-25"
                ],
                [
                    "service_id"=> 999,
                    "service_date"=> "1401-03-24"
                ],
                [
                    "service_id"=> 1000,
                    "service_date"=> "1401-05-31"
                ],
                [
                    "service_id"=> 1002,
                    "service_date"=> "1401-04-22"
                ],
                [
                    "service_id"=> 1001,
                    "service_date"=> "1401-05-30"
                ],
                [
                    "service_id"=> 1005,
                    "service_date"=> "1401-06-21"
                ],
                [
                    "service_id"=> 1004,
                    "service_date"=> "1401-06-30"
                ],
                [
                    "service_id"=> 1006,
                    "service_date"=> "1401-07-12"
                ],
                [
                    "service_id"=> 1008,
                    "service_date"=> "1401-07-27"
                ],
                [
                    "service_id"=> 1010,
                    "service_date"=> "1401-08-16"
                ],
                [
                    "service_id"=> 1011,
                    "service_date"=> "1401-08-23"
                ],
                [
                    "service_id"=> 1012,
                    "service_date"=> "1401-08-28"
                ],
                [
                    "service_id"=> 1013,
                    "service_date"=> "1401-08-16"
                ],
                [
                    "service_id"=> 1009,
                    "service_date"=> "1401-08-08"
                ],
                [
                    "service_id"=> 1014,
                    "service_date"=> "1401-08-30"
                ],
                [
                    "service_id"=> 1015,
                    "service_date"=> "1401-09-30"
                ],
                [
                    "service_id"=> 1016,
                    "service_date"=> "1401-08-29"
                ],
                [
                    "service_id"=> 1017,
                    "service_date"=> "1401-08-17"
                ],
                [
                    "service_id"=> 1018,
                    "service_date"=> "1401-08-28"
                ],
                [
                    "service_id"=> 1021,
                    "service_date"=> "1401-09-29"
                ],
                [
                    "service_id"=> 1019,
                    "service_date"=> "1401-09-23"
                ],
                [
                    "service_id"=> 1020,
                    "service_date"=> "1401-09-09"
                ],
                [
                    "service_id"=> 1022,
                    "service_date"=> "1401-09-05"
                ],
                [
                    "service_id"=> 1024,
                    "service_date"=> "1401-09-05"
                ],
                [
                    "service_id"=> 1025,
                    "service_date"=> "1401-10-25"
                ]
            ]
        ];
        $models = [
            'membership' => 'App\MembershipService',
            'it_takhfif' => 'App\ItTakhfifService',
            'banner' => 'App\BannerService',
        ];
        foreach($allServices as $modelKey => $services){
            $model = $models[$modelKey];
            foreach ($services as $service){
                $jDate = Jalalian::fromFormat('Y-m-d', $service['service_date']);
                $model::where('id',$service['service_id'])
                    ->update(['service_date' => $jDate->toCarbon()->format('Y-m-d')]);
            }
        }

        DB::table('api_banner_services')->whereNull('service_date')->update([
            'service_date' => DB::raw('start_at')
        ]);

        DB::table('api_membership_services')->whereNull('service_date')->update([
            'service_date' => DB::raw('start_at')
        ]);

        DB::table('api_it_takhfif_services')->whereNull('service_date')->update([
            'service_date' => DB::raw('start_at'),
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_membership_services', function (Blueprint $table) {
            $table->dropForeign('wp_api_membership_services_terminate_cause_id_foreign');
            $table->dropColumn('terminate_cause_id');
            $table->dropColumn('comment');
            $table->dropColumn('status');
            $table->dropColumn('terminated_date');
            $table->dropColumn('service_date');
            $table->dropColumn('return_amount');
            $table->dropColumn('is_deduction_sales_expert');
        });

        Schema::table('api_banner_services', function (Blueprint $table) {
            $table->dropForeign('wp_api_banner_services_terminate_cause_id_foreign');
            $table->dropColumn('terminate_cause_id');
            $table->dropColumn('comment');
            $table->dropColumn('status');
            $table->dropColumn('terminated_date');
            $table->dropColumn('service_date');
            $table->dropColumn('return_amount');
            $table->dropColumn('is_deduction_sales_expert');
        });

        Schema::table('api_it_takhfif_services', function (Blueprint $table) {
            $table->dropForeign('wp_api_it_takhfif_services_terminate_cause_id_foreign');
            $table->dropColumn('terminate_cause_id');
            $table->dropColumn('comment');
            $table->dropColumn('status');
            $table->dropColumn('terminated_date');
            $table->dropColumn('service_date');
            $table->dropColumn('return_amount');
            $table->dropColumn('is_deduction_sales_expert');
        });
    }
}
