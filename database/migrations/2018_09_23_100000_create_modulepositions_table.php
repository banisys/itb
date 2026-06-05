<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateModulepositionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_modulepositions', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 11); // position_1, ...
            $table->string('label');
            $table->tinyInteger('capacity')->default(1);
            $table->string('code', 10)->nullable();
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
        Schema::dropIfExists('api_modulepositions');
    }

    protected function populate()
    {
        DB::table('api_modulepositions')->insert([
            [
                'name' => 'position-1',
                'label' => 'منوی بالا',
                'capacity' => 1,
            ],
            [
                'name' => 'position-2',
                'label' => 'عنوان سایت',
                'capacity' => 1,
            ],
            [
                'name' => 'position-3',
                'label' => 'لوگو',
                'capacity' => 1,
            ],
            [
                'name' => 'position-4',
                'label' => 'منوی اصلی',
                'capacity' => 1,
            ],
            [
                'name' => 'position-5',
                'label' => 'مگامنوی دسته بندی ها',
                'capacity' => 1,
            ],
            [
                'name' => 'position-6',
                'label' => 'مسیر سایت',
                'capacity' => 1,
            ],
            [
                'name' => 'position-7',
                'label' => 'کنار اسلایدشو',
                'capacity' => 1,
            ],
            [
                'name' => 'position-8',
                'label' => 'اسلایدشو',
                'capacity' => 1,
            ],
            [
                'name' => 'position-9',
                'label' => 'کنار پیشنهاد ویژه 1',
                'capacity' => 1,
            ],
            [
                'name' => 'position-10',
                'label' => 'بنر 1',
                'capacity' => 2,
            ],
            [
                'name' => 'position-11',
                'label' => 'پیشنهاد ویژه 1',
                'capacity' => 1,
            ],
            [
                'name' => 'position-12',
                'label' => 'بنر 2',
                'capacity' => 4,
            ],
            [
                'name' => 'position-13',
                'label' => 'پیشنهاد ویژه 2',
                'capacity' => 1,
            ],
            [
                'name' => 'position-14',
                'label' => 'بنر 3',
                'capacity' => 2,
            ],
            [
                'name' => 'position-15',
                'label' => 'بنر 4',
                'capacity' => 2,
            ],
            [
                'name' => 'position-16',
                'label' => 'دسته بندی ها',
                'capacity' => 2,
            ],
            [
                'name' => 'position-17',
                'label' => 'بنر 5',
                'capacity' => 4,
            ],
            [
                'name' => 'position-18',
                'label' => 'بنر 6',
                'capacity' => 4,
            ],
            [
                'name' => 'position-19',
                'label' => 'بنر 7',
                'capacity' => 1,
            ],
            [
                'name' => 'position-20',
                'label' => 'تازه ترین اخبار',
                'capacity' => 1,
            ],
            [
                'name' => 'position-21',
                'label' => 'بنر 8',
                'capacity' => 2,
            ],
            [
                'name' => 'position-22',
                'label' => 'شرکت های بروز شده',
                'capacity' => 1,
            ],
            [
                'name' => 'position-23',
                'label' => 'بنر 9',
                'capacity' => 2,
            ],
            [
                'name' => 'position-24',
                'label' => 'پربازدیدترین کالاها',
                'capacity' => 1,
            ],
            [
                'name' => 'position-25',
                'label' => 'جدیدترین کالاها',
                'capacity' => 1,
            ],
            [
                'name' => 'position-26',
                'label' => 'مجوزها',
                'capacity' => 1,
            ],
            [
                'name' => 'position-27',
                'label' => 'لینک ها',
                'capacity' => 1,
            ],
            [
                'name' => 'position-28',
                'label' => 'شبکه های اجتماعی',
                'capacity' => 1,
            ],
            [
                'name' => 'position-29',
                'label' => 'درباره ما و لینک ها',
                'capacity' => 6,
            ],
            [
                'name' => 'position-30',
                'label' => 'منوی پایین',
                'capacity' => 1,
            ],
            [
                'name' => 'position-31',
                'label' => 'کپی رایت',
                'capacity' => 1,
            ],
        ]);
    }
}
