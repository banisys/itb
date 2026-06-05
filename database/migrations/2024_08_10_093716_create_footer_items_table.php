<?php

use App\Models\FooterItem;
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
        Schema::create('api_footer_items', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('position');
            $table->string('title');
            $table->string('link');
            $table->string('count_based_on')->nullable();
            $table->timestamps();
        });

        $items = [
            [
                'position' => 1,
                'title' => 'درباره آی تی بازار',
                'link' => 'https://www.itbazar.com/about',
            ],
            [
                'position' => 2,
                'title' => 'تماس با آی تی بازار',
                'link' => 'https://www.itbazar.com/contact-us',
            ],
            [
                'position' => 3,
                'title' => 'آی تی مگ',
                'link' => 'https://www.itbazar.com/mag/',
            ],
            [
                'position' => 4,
                'title' => 'اطلاعیه ها',
                'link' => 'https://www.itbazar.com/_30.aspx',
            ],
            [
                'position' => 5,
                'title' => 'قوانین و مقررات',
                'link' => 'https://www.itbazar.com/_48.aspx',
            ],
            [
                'position' => 6,
                'title' => 'ثبت فروشگاه',
                'link' => 'https://www.itbazar.com/register/seller',
            ],
            [
                'position' => 7,
                'title' => 'گارانتی های معتبر',
                'link' => 'https://www.itbazar.com/guaranties',
                'count_based_on' => 'valid guarantees',
            ],
            [
                'position' => 8,
                'title' => 'فروشگاه های عضو',
                'link' => 'https://www.itbazar.com/sellers',
                'count_based_on' => 'member sellers',
            ],
            [
                'position' => 9,
                'title' => 'محصولات جدید',
                'link' => 'https://www.itbazar.com/newestproducts.aspx',
            ],
            [
                'position' => 10,
                'title' => 'تبلیغات در آی تی بازار',
                'link' => 'https://www.itbazar.com/_22.aspx',
            ],
        ];

        foreach ($items as $item) FooterItem::create($item);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_footer_items');
    }
};
