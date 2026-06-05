<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CreateWidgettypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_widgettypes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 50);
            $table->string('label');
            $table->text('params');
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
        Schema::dropIfExists('api_widgettypes');
    }

    /**
     * @return void
     */
    protected function populate(): void
    {
        DB::table('api_widgettypes')->insert([
            [
                'name' => 'menu.user',
                'label' => 'منوی کاربر',
                'params' => json_encode([
                    'menu_id' => 0,
                ]),
            ],
            [
                'name' => 'menu.main',
                'label' => 'منوی اصلی',
                'params' => json_encode([
                    'menu_id' => 0,
                ]),
            ],
            [
                'name' => 'menu.simple',
                'label' => 'منوی ساده',
                'params' => json_encode([
                    'menu_id' => 0,
                ]),
            ],
            [
                'name' => 'html',
                'label' => 'متن html دلخواه',
                'params' => '{}',
            ],
            [
                'name' => 'categories.menu',
                'label' => 'مگامنوی دسته بندی ها',
                'params' => '{}',
            ],
            [
                'name' => 'categories.tree',
                'label' => 'نمایش درختی دسته بندی ها',
                'params' => '{}',
            ],
            [
                'name' => 'products',
                'label' => 'محصولات',
                'params' => json_encode([
                    'sort_field' => 'id',
                    'sort_direction' => 'desc',
                    'count' => 10,
                    'layout' => 'horizontal',
                ]),
            ],
            [
                'name' => 'sellers',
                'label' => 'فروشندگان',
                'params' => json_encode([
                    'count' => 20,
                    'visible_count' => 5,
                ]),
            ],
            [
                'name' => 'links',
                'label' => 'مگامنوی دسته بندی ها',
                'params' => json_encode([
                    'category_id' => 0,
                    'columns_count' => 1,
                ]),
            ],
            [
                'name' => 'carousel',
                'label' => 'کاروسل',
                'params' => json_encode([
                    'width' => 0,
                    'height' => 0,
                ]),
            ],
            [
                'name' => 'breadcrumb',
                'label' => 'مسیر سایت',
                'params' => '{}',
            ],
            [
                'name' => 'articles',
                'label' => 'مقالات',
                'params' => json_encode([
                    'sort_field' => 'ID',
                    'sort_direction' => 'desc',
                    'count' => 4,
                    'links' => 15,
                ]),
            ],
        ]);
    }

}
