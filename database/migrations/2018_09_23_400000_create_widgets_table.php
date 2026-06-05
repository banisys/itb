<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Carbon\Carbon;
use App\Models\Widget;
use App\Models\Module;
use App\Models\Widgettype;
use App\Models\Moduleposition;
use App\Models\BannerService;

class CreateWidgetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_widgets', function (Blueprint $table) {
            // Structure
            $table->increments('id');
            $table->string('title');
            $table->unsignedInteger('module_id');
            $table->unsignedInteger('widgettype_id');
            $table->text('content')->nullable();
            $table->string('css_class')->nullable();
            $table->boolean('show_title')->default(false);
            $table->string('link_title')->nullable();
            $table->text('params');
            $table->timestamps();

            // Index
            $table->foreign('module_id')->references('id')->on('api_modules');
            $table->foreign('widgettype_id')->references('id')->on('api_widgettypes');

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
        Schema::dropIfExists('api_widgets');
    }

    /**
     * @return void
     */
    protected function populate(): void
    {
        // Insert some stuff
        $now = Carbon::now();
        $exp = $now->addDays(10);

        // position-1: Guest menu
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-1')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [4],
        ]);
        Widget::create([
            'title' => 'منوی مهمان',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'menu.user')->first()->id,
            'content' => null,
            'css_class' => null,
            'show_title' => false,
            'link_title' => null,
            'params' => [
                'menu_id' => 2,
            ],
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // position-1: Admin menu
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-1')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,5],
        ]);
        Widget::create([
            'title' => 'منوی ادمین',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'menu.user')->first()->id,
            'content' => null,
            'css_class' => null,
            'show_title' => false,
            'link_title' => null,
            'params' => [
                'menu_id' => 5,
            ],
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // position-1: Seller menu
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-1')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [2],
        ]);
        Widget::create([
            'title' => 'منوی فروشنده',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'menu.user')->first()->id,
            'content' => null,
            'css_class' => null,
            'show_title' => false,
            'link_title' => null,
            'params' => [
                'menu_id' => 6,
            ],
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // position-1: User menu
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-1')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [3],
        ]);
        Widget::create([
            'title' => 'منوی کاربر عادی',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'menu.user')->first()->id,
            'content' => null,
            'css_class' => null,
            'show_title' => false,
            'link_title' => null,
            'params' => [
                'menu_id' => 7,
            ],
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // position-2: Slogan
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-2')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'شعار',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'html')->first()->id,
            'content' => 'مرجع قیمت روز کالاهای دیجیتال و معرفی منابع فروش بازار آی تی ایران',
            'css_class' => 'slogan',
            'show_title' => false,
            'link_title' => null,
            'params' => '{}',
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // position-3: Logo
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-3')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'لوگو',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'html')->first()->id,
            'content' => '<a href="" class="img-logo"></a>',
            'css_class' => 'logo',
            'show_title' => false,
            'link_title' => null,
            'params' => '{}',
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // position-4: Mainmenu with search
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-4')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'منوی اصلی',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'menu.main')->first()->id,
            'content' => null,
            'css_class' => null,
            'show_title' => false,
            'link_title' => null,
            'params' => [
                'menu_id' => 1,
            ],
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // position-5: Categories megamenu
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-5')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'مگامنوی دسته بندی ها',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'categories.menu')->first()->id,
            'content' => null,
            'css_class' => null,
            'show_title' => false,
            'link_title' => null,
            'params' => '{}',
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // position-6: Breadcrumb
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-6')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'مسیر سایت',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'breadcrumb')->first()->id,
            'content' => null,
            'css_class' => null,
            'show_title' => false,
            'link_title' => null,
            'params' => '{}',
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // position-7: Beside slideshow
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-7')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'کنار اسلایدشو',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'html')->first()->id,
            'content' => 'کنار اسلایدشو',
            'css_class' => null,
            'show_title' => false,
            'link_title' => null,
            'params' => '{}',
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // position-8: Slideshow
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-8')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'اسلایدشو صفحه اصلی',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'html')->first()->id,
            'content' => 'اسلایدشو صفحه اصلی',
            'css_class' => null,
            'show_title' => false,
            'link_title' => null,
            'params' => '{}',
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // position-9: Beside special suggest
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-9')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'کنار پیشنهاد ویژه',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'html')->first()->id,
            'content' => 'کنار پیشنهاد ویژه',
            'css_class' => null,
            'show_title' => false,
            'link_title' => null,
            'params' => '{}',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // position-10: Banner-1
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-10')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        BannerService::create([
            'user_id' => 2,
            'module_id' => $module->id,
            'start_at' => $now,
            'end_at' => $exp,
        ]);

        // position-11: Special suggest 1
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-11')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'پیشنهاد ویژه 1',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'html')->first()->id,
            'content' => null,
            'css_class' => null,
            'show_title' => true,
            'link_title' => null,
            'params' => '{}',
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // position-12: Banner-2
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-12')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        BannerService::create([
            'user_id' => 2,
            'module_id' => $module->id,
            'start_at' => $now,
            'end_at' => $exp,
        ]);


        // position-13: Special suggest 2
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-13')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'پیشنهاد ویژه 2',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'html')->first()->id,
            'content' => null,
            'css_class' => null,
            'show_title' => true,
            'link_title' => null,
            'params' => '{}',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // position-14: Banner-3
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-14')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        BannerService::create([
            'user_id' => 2,
            'module_id' => $module->id,
            'start_at' => $now,
            'end_at' => $exp,
        ]);

        // position-15: Banner-4
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-15')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        BannerService::create([
            'user_id' => 2,
            'module_id' => $module->id,
            'start_at' => $now,
            'end_at' => $exp,
        ]);


        // position-16: Categories tree
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-16')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'کالاهای دیجیتال',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'categories.tree')->first()->id,
            'content' => null,
            'css_class' => null,
            'show_title' => true,
            'link_title' => null,
            'params' => '{}',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // position-16: Vertical new products
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-16')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'جدیدترین کالاهای دیجیتال',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'products')->first()->id,
            'content' => null,
            'css_class' => null,
            'show_title' => true,
            'link_title' => 'newestproducts.aspx',
            'params' => [
                'sort_field' => 'id',
                'sort_direction' => 'desc',
                'count' => 10,
                'layout' => 'vertical',
            ],
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // position-17: Banner-5
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-17')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        BannerService::create([
            'user_id' => 2,
            'module_id' => $module->id,
            'start_at' => $now,
            'end_at' => $exp,
        ]);

        // position-18: Banner-6
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-18')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        BannerService::create([
            'user_id' => 2,
            'module_id' => $module->id,
            'start_at' => $now,
            'end_at' => $exp,
        ]);

        // position-19: Banner-7
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-19')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        BannerService::create([
            'user_id' => 2,
            'module_id' => $module->id,
            'start_at' => $now,
            'end_at' => $exp,
        ]);

        // position-20: New articles
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-20')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'تازه ترین اخبار',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'articles')->first()->id,
            'content' => null,
            'css_class' => null,
            'show_title' => true,
            'link_title' => 'blog',
            'params' => [
                'sort_field' => 'ID',
                'sort_direction' => 'desc',
                'count' => 4,
                'links' => 15,
            ],
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // position-21: Banner-8
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-21')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        BannerService::create([
            'user_id' => 2,
            'module_id' => $module->id,
            'start_at' => $now,
            'end_at' => $exp,
        ]);


        // position-22: Updated sellers
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-22')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'شرکت های بروز شده',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'sellers')->first()->id,
            'content' => null,
            'css_class' => null,
            'show_title' => true,
            'link_title' => null,
            'params' => [
                'count' => 20,
                'visible_count' => 5,
            ],
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // position-23: Banner-9
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-23')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        BannerService::create([
            'user_id' => 2,
            'module_id' => $module->id,
            'start_at' => $now,
            'end_at' => $exp,
        ]);

        // position-24: Top products
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-24')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'پرفروش ترین کالاهای دیجیتال',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'products')->first()->id,
            'content' => null,
            'css_class' => null,
            'show_title' => true,
            'link_title' => 'morevisitedproduct.aspx',
            'params' => [
                'sort_field' => 'clicks',
                'sort_direction' => 'desc',
                'count' => 10,
                'layout' => 'horizontal',
            ],
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // position-25: New products
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-25')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'جدید ترین کالاهای دیجیتال',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'products')->first()->id,
            'content' => null,
            'css_class' => null,
            'show_title' => true,
            'link_title' => 'newestproducts.aspx',
            'params' => [
                'sort_field' => 'id',
                'sort_direction' => 'desc',
                'count' => 10,
                'layout' => 'horizontal',
            ],
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // position-26: Certificates
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-26')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'نماد اعتماد الکترونیکی',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'html')->first()->id,
            'content' => 'نماد اعتماد الکترونیکی',
            'css_class' => null,
            'show_title' => false,
            'link_title' => null,
            'params' => '{}',
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // position-27: Prices Links
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-27')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'لیست قیمت محصولات بازار آی تی',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'links')->first()->id,
            'content' => null,
            'css_class' => 'links',
            'show_title' => true,
            'link_title' => null,
            'params' => [
                'category_id' => 6,
                'columns_count' => 4,
            ],
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // position-28: Social
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-28')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'شبکه های اجتماعی',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'html')->first()->id,
            'content' => '<ul class="socials">
	<li>
		<a href="https://t.me/joinchat/Byu-8D1Z2YM_Xlww2YesAQ">
			<i class="icon-telegram"></i>
		</a>
	</li>
	<li>
		<a href="https://www.instagram.com/itbazar_com/">
			<i class="icon-instagram"></i>
		</a>
	</li>
	<li>
		<a href="https://plus.google.com/+Itbazarsite">
			<i class="icon-plus"></i>
		</a>
	</li>
	<li>
		<a href="https://ir.linkedin.com/in/itbazar">
			<i class="icon-linkedin"></i>
		</a>
	</li>
</ul>',
            'css_class' => null,
            'show_title' => false,
            'link_title' => null,
            'params' => '{}',
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // position-29: About
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-29')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'آی تی بازار چگونه کار می کند؟',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'html')->first()->id,
            'content' => '<p class="text-justify">
در حال حاضر سایت
	<a href="https://www.itbazar.com">itbazar.com</a>
تنها سایت 100% اختصاصی در زمینه IT به زبان فارسی میباشد که از سال 89 تا کنون به ارائه خدمات در خصوص معرفی منابع و فعالان بخش IT و کالاهای دیجیتال به مصرف کنندگان نهایی با امکان مقایسه قیمت بین صدها فروشنده ...
</p>',
            'css_class' => null,
            'show_title' => true,
            'link_title' => null,
            'params' => '{}',
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // position-29: Footer Links 1
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-29')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'بازار موبایل',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'links')->first()->id,
            'content' => null,
            'css_class' => 'links',
            'show_title' => true,
            'link_title' => 'sc_10.aspx',
            'params' => [
                'category_id' => 1,
                'columns_count' => 1,
            ],
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // position-29: Footer Links 2
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-29')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'قیمت لپ تاپ',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'links')->first()->id,
            'content' => null,
            'css_class' => 'links',
            'show_title' => true,
            'link_title' => 'sc_46.aspx',
            'params' => [
                'category_id' => 2,
                'columns_count' => 1,
            ],
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // position-29: Footer Links 3
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-29')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'ماشین اداری',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'links')->first()->id,
            'content' => null,
            'css_class' => 'links',
            'show_title' => true,
            'link_title' => 'sc_29.aspx',
            'params' => [
                'category_id' => 3,
                'columns_count' => 1,
            ],
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // position-29: Footer Links 4
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-29')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'قیمت سرور',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'links')->first()->id,
            'content' => null,
            'css_class' => 'links',
            'show_title' => true,
            'link_title' => 'sc_50.aspx',
            'params' => [
                'category_id' => 4,
                'columns_count' => 1,
            ],
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // position-29: Footer Links 5
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-29')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'تجهیزات شبکه',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'links')->first()->id,
            'content' => null,
            'css_class' => 'links',
            'show_title' => true,
            'link_title' => 'sc_30.aspx',
            'params' => [
                'category_id' => 5,
                'columns_count' => 1,
            ],
            'created_at' => $now,
            'updated_at' => $now,
        ]);


        // position-30: Footer menu
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-30')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'منوی پایین',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'menu.simple')->first()->id,
            'content' => null,
            'css_class' => 'menu',
            'show_title' => false,
            'link_title' => null,
            'params' => [
                'menu_id' => 4,
            ],
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // position-31: Copyright
        $module = Module::create([
            'moduleposition_id' => Moduleposition::where('name', 'position-31')->first()->id,
            'ordering' => 0,
            'status' => 'p',
            'roles' => [1,2,3,4,5],
        ]);
        Widget::create([
            'title' => 'کپی رایت',
            'module_id' => $module->id,
            'widgettype_id' => Widgettype::where('name', 'html')->first()->id,
            'content' => '<p>تمامي حقوق سايت آي تي بازار ، نزد
	<a href="https://www.itbazar.com">موسسه سروش ارتباطات سورنا </a>
	محفوظ است، کپي برداري به هر نحو از محتواي سايت طبق شرع و قانون مجاز نمي باشد و بر اساس ماده 12 قانون جرايم رايانه اي پيگرد قانوني دارد.
</p>
<p class="en">
	<a href="https://www.itbazar.com">itbazar.com</a> -  Copyright 2005-2018, Itbazar.com
</p>
<p>
    <a href="https://www.web24.ir" target="_blank">طراحی سایت توسط وب 24</a>
</p>',
            'css_class' => 'copyright',
            'show_title' => false,
            'link_title' => null,
            'params' => '{}',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

}
