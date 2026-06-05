<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Models\Menu;

class CreateMenusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_menus', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('link')->nullable();
            $table->unsignedInteger('ordering')->default(0);
            $table->string('status', 1)->default('u'); // p, u, a, t
            $table->string('comment', 350)->nullable();
            $table->timestamps();

            $table->nestedSet();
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
        Schema::dropIfExists('api_menus');
    }

    /**
     * @return void
     */
    protected function populate(): void
    {
        // Insert some stuff

        // Create main menu
        $main_menu = Menu::create(['id' => 1, 'name' => 'منوی اصلی', 'status' => 'p']);

        // Create guest menu
        $guest_menu = Menu::create(['id' => 2, 'name' => 'منوی مهمان', 'status' => 'p']);

        // Create categories menu
        Menu::create(['id' => 3, 'name' => 'منوی تصویری دسته بندی ها', 'status' => 'p']);

        // Create footer menu
        $footer_menu = Menu::create(['id' => 4, 'name' => 'منوی پایین', 'status' => 'p']);

        // Create admin menu
        $admin_menu = Menu::create(['id' => 5, 'name' => 'منوی ادمین', 'status' => 'p']);

        // Create seller menu
        $seller_menu = Menu::create(['id' => 6, 'name' => 'منوی فروشنده', 'status' => 'p']);

        // Create user menu
        $user_menu = Menu::create(['id' => 7, 'name' => 'منوی کاربر عادی', 'status' => 'p']);


        // main menu children
        $main_menu->children()->create(['name' => 'آی تی بازار', 'link' => '/', 'status' => 'p', 'ordering' => 0]);
        $main_menu->children()->create(['name' => 'مراکز فروش', 'link' => '_16.aspx', 'status' => 'p', 'ordering' => 1]);
        $main_menu->children()->create(['name' => 'گارانتی های معتبر', 'link' => '_17.aspx', 'status' => 'p', 'ordering' => 2]);
        $main_menu->children()->create(['name' => 'اخبار', 'link' => '_19.aspx', 'status' => 'p', 'ordering' => 3]);
        $main_menu->children()->create(['name' => 'افزایش فروش', 'link' => '_22.aspx', 'status' => 'p', 'ordering' => 4]);
        $main_menu->children()->create(['name' => 'مقالات آی تی', 'link' => '_38.aspx', 'status' => 'p', 'ordering' => 5]);

        $temp_parent = $main_menu->children()->create(['name' => 'ارتباط با ما', 'link' => '_24.aspx', 'status' => 'p', 'ordering' => 6]);
        $temp_parent->children()->create(['name' => 'درباره آی تی بازار', 'link' => '_20.aspx', 'status' => 'p', 'ordering' => 0]);
        $temp_parent->children()->create(['name' => 'تماس با آی تی بازار', 'link' => '_21.aspx', 'status' => 'p', 'ordering' => 1]);
        $temp_parent->children()->create(['name' => 'اطلاعیه های آی تی بازار', 'link' => '_30.aspx', 'status' => 'p', 'ordering' => 2]);
        $temp_parent->children()->create(['name' => 'نظرات کاربران درباره آی تی بازار', 'link' => '', 'status' => 'p', 'ordering' => 3]);
        $temp_parent->children()->create(['name' => 'قوانین و مقررارت آی تی بازار', 'link' => '_48.aspx', 'status' => 'p', 'ordering' => 4]);

        // guest menu children
        $guest_menu->children()->create(['name' => 'ورود', 'link' => 'login', 'status' => 'p', 'ordering' => 0]);
        $guest_menu->children()->create(['name' => 'عضویت', 'link' => 'register', 'status' => 'p', 'ordering' => 1]);
        $guest_menu->children()->create(['name' => 'بازیابی رمز عبور', 'link' => 'password/reset', 'status' => 'p', 'ordering' => 2]);

        // footer menu children
        $footer_menu->children()->create(['name' => 'آی تی بازار', 'link' => '/', 'status' => 'p', 'ordering' => 0]);
        $footer_menu->children()->create(['name' => 'مراکز فروش', 'link' => '_16.aspx', 'status' => 'p', 'ordering' => 1]);
        $footer_menu->children()->create(['name' => 'گارانتی های معتبر', 'link' => '_17.aspx', 'status' => 'p', 'ordering' => 2]);
        $footer_menu->children()->create(['name' => 'اخبار آی تی', 'link' => 'blog/', 'status' => 'p', 'ordering' => 3]);
        $footer_menu->children()->create(['name' => 'مقالات آی تی', 'link' => 'blog/', 'status' => 'p', 'ordering' => 4]);
        $footer_menu->children()->create(['name' => 'انجمن بازار آی تی', 'link' => '_43.aspx', 'status' => 'p', 'ordering' => 5]);
        $footer_menu->children()->create(['name' => 'محصولات بروز شده', 'link' => 'upproducts.aspx', 'status' => 'p', 'ordering' => 6]);
        $footer_menu->children()->create(['name' => 'ارتباط با ما', 'link' => 'blog/contact', 'status' => 'p', 'ordering' => 7]);

        // admin menu children
        $admin_menu->children()->create(['name' => 'داشبورد', 'link' => 'admin', 'status' => 'p', 'ordering' => 0]);
        $admin_menu->children()->create(['name' => '-', 'link' => '', 'status' => 'p', 'ordering' => 1]);
        $admin_menu->children()->create(['name' => 'خروج', 'link' => 'admin/logout', 'status' => 'p', 'ordering' => 2]);

        // seller menu children
        $seller_menu->children()->create(['name' => 'داشبورد', 'link' => 'seller', 'status' => 'p', 'ordering' => 0]);
        $seller_menu->children()->create(['name' => 'پروفایل فروشگاه', 'link' => 'seller/store/view', 'status' => 'p', 'ordering' => 1]);
        $seller_menu->children()->create(['name' => 'ویرایش اطلاعات کاربر', 'link' => 'seller/profile', 'status' => 'p', 'ordering' => 2]);
        $seller_menu->children()->create(['name' => 'ویرایش اطلاعات فروشگاه', 'link' => 'seller/store', 'status' => 'p', 'ordering' => 3]);
        $seller_menu->children()->create(['name' => 'سفارشات', 'link' => 'seller/orders', 'status' => 'p', 'ordering' => 4]);
        $seller_menu->children()->create(['name' => 'سرویس های بنر', 'link' => 'seller/banner-services', 'status' => 'p', 'ordering' => 5]);
        $seller_menu->children()->create(['name' => 'سرویس های عضویت', 'link' => 'seller/membership-services', 'status' => 'p', 'ordering' => 6]);
        $seller_menu->children()->create(['name' => 'صندوق پیام', 'link' => 'seller/messages', 'status' => 'p', 'ordering' => 7]);
        $seller_menu->children()->create(['name' => 'شارژ حساب', 'link' => 'seller/payments', 'status' => 'p', 'ordering' => 8]);
        $seller_menu->children()->create(['name' => 'کالای جدید', 'link' => 'seller/prices/create', 'status' => 'p', 'ordering' => 9]);
        $seller_menu->children()->create(['name' => 'لیست قیمت ها', 'link' => 'seller/prices', 'status' => 'p', 'ordering' => 10]);
        $seller_menu->children()->create(['name' => 'روبات', 'link' => 'seller/bot', 'status' => 'p', 'ordering' => 11]);
        $seller_menu->children()->create(['name' => '-', 'link' => '', 'status' => 'p', 'ordering' => 12]);
        $seller_menu->children()->create(['name' => 'تغییر رمز', 'link' => 'seller/password', 'status' => 'p', 'ordering' => 13]);
        $seller_menu->children()->create(['name' => '-', 'link' => '', 'status' => 'p', 'ordering' => 14]);
        $seller_menu->children()->create(['name' => 'خروج', 'link' => 'seller/logout', 'status' => 'p', 'ordering' => 15]);

        // user menu children
        $user_menu->children()->create(['name' => 'داشبورد', 'link' => 'user', 'status' => 'p', 'ordering' => 0]);
        $user_menu->children()->create(['name' => 'ویرایش اطلاعات کاربر', 'link' => 'user/profile', 'status' => 'p', 'ordering' => 1]);
        $user_menu->children()->create(['name' => 'صندوق پیام', 'link' => 'seller/messages', 'status' => 'p', 'ordering' => 2]);
        $seller_menu->children()->create(['name' => '-', 'link' => '', 'status' => 'p', 'ordering' => 3]);
        $user_menu->children()->create(['name' => 'تغییر رمز', 'link' => 'user/password', 'status' => 'p', 'ordering' => 4]);
        $user_menu->children()->create(['name' => '-', 'link' => '', 'status' => 'p', 'ordering' => 5]);
        $user_menu->children()->create(['name' => 'خروج', 'link' => 'user/logout', 'status' => 'p', 'ordering' => 6]);
    }
}
