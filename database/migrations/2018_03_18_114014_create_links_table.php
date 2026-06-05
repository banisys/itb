<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class CreateLinksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_links', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('link_category_id');
            $table->string('title', 200);
            $table->string('url', 500);
            $table->unsignedInteger('ordering')->default(1);
            $table->string('status', 1)->default('u'); // p, u, a, t
            $table->timestamps();

            $table->foreign('link_category_id')->references('id')->on('api_link_categories');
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
        Schema::dropIfExists('api_links');
    }

    protected function populate()
    {
        $now = Carbon::now();
        // Insert some stuff
        DB::table('api_links')->insert([
            [
                'id' => 201,
                'link_category_id' => 1,
                'title' => 'گوشی موبایل آیفون',
                'url' => 'sc_10_6.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 202,
                'link_category_id' => 1,
                'title' => 'گوشی موبایل سامسونگ',
                'url' => 'sc_10_3.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 203,
                'link_category_id' => 1,
                'title' => 'گوشی موبایل هواوی',
                'url' => 'sc_10_73.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 204,
                'link_category_id' => 1,
                'title' => 'گوشی موبایل ال جی',
                'url' => 'sc_10_9.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 205,
                'link_category_id' => 1,
                'title' => 'گوشی موبایل شیائومی',
                'url' => 'sc_10_703.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 206,
                'link_category_id' => 2,
                'title' => 'لپ تاپ ایسوس',
                'url' => 'sc_46_1.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 207,
                'link_category_id' => 2,
                'title' => 'لپ تاپ لنوو',
                'url' => 'sc_46_86.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 208,
                'link_category_id' => 2,
                'title' => 'لپ تاپ اچ پی',
                'url' => 'sc_46_4.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 209,
                'link_category_id' => 2,
                'title' => 'لپ تاپ اپل',
                'url' => 'sc_46_6.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 210,
                'link_category_id' => 2,
                'title' => 'لپ تاپ ایسر',
                'url' => 'sc_46_2.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 211,
                'link_category_id' => 2,
                'title' => 'لپ تاپ دل',
                'url' => 'sc_46_7.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 212,
                'link_category_id' => 3,
                'title' => 'پرینتر',
                'url' => 'sc_38.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 213,
                'link_category_id' => 3,
                'title' => 'کارتریج',
                'url' => 'sc_43.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 214,
                'link_category_id' => 3,
                'title' => 'دستگاه فتوکپی',
                'url' => 'sc_40.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 215,
                'link_category_id' => 3,
                'title' => 'ویدئو پروژکتور',
                'url' => 'sc_86.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 216,
                'link_category_id' => 3,
                'title' => 'بارکدخوان',
                'url' => 'sc_42.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 217,
                'link_category_id' => 3,
                'title' => 'جی پی اس',
                'url' => 'sc_143.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 218,
                'link_category_id' => 4,
                'title' => 'سرور اچ پی',
                'url' => 'sc_50_4.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 219,
                'link_category_id' => 4,
                'title' => 'سرور سوپرمایکرو',
                'url' => 'sc_50_191.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 220,
                'link_category_id' => 4,
                'title' => 'سرور دل',
                'url' => 'sc_50_7.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 221,
                'link_category_id' => 4,
                'title' => 'سرور ایسوس',
                'url' => 'sc_50_1.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 222,
                'link_category_id' => 4,
                'title' => 'مادربرد سرور',
                'url' => 'sc_50_164.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 223,
                'link_category_id' => 4,
                'title' => 'هارد سرور',
                'url' => 'sc_50_162.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 224,
                'link_category_id' => 5,
                'title' => 'سوئیچ سیسکو',
                'url' => 'sc_129_152.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 225,
                'link_category_id' => 5,
                'title' => 'روتر میکروتیک',
                'url' => 'sc_51_128.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 226,
                'link_category_id' => 5,
                'title' => 'مودم دی لینک',
                'url' => 'sc_51_66.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 227,
                'link_category_id' => 5,
                'title' => 'مودم تی پی لینک',
                'url' => 'sc_51_16.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 228,
                'link_category_id' => 5,
                'title' => 'کابل شبکه',
                'url' => 'sc_136.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
            [
                'id' => 229,
                'link_category_id' => 5,
                'title' => 'تجهیزات پسیو',
                'url' => 'sc_138.aspx',
                'created_at' => $now,
                'updated_at' => $now,
                'status' => 'p',
            ],
        ]);
    }
}
