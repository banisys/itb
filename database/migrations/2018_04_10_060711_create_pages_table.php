<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Models\Page;

class CreatePagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_pages', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('label')->nullable();
            $table->string('title')->nullable();
            $table->string('route_uri');
            $table->string('route_name');
            $table->string('type', 20);
            $table->string('page_title')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('meta_description', 350)->nullable();
            $table->text('description')->nullable();
            $table->string('css_class')->nullable();
            $table->string('status', 1)->default('u');
            $table->timestamps();
            $table->nestedSet();

            // Index
            $table->unique('id');
            $table->index('status');
            $table->index('type');
            $table->index('name');
            $table->index('page_title');
            $table->index('meta_keywords');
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
        Schema::dropIfExists('api_pages');
    }

    /**
     * @return void
     */
    protected function populate(): void
    {
        $now = Carbon::now();
        // Insert some stuff
        DB::statement("SET foreign_key_checks=0");
        DB::table('api_pages')->insert([
            [
                'id' => 1,
                'parent_id' => null,
                'name' => 'آی تی بازار',
                'type' => 'page',
                'route_uri' => '/',
                'route_name' => 'site.index',
                'css_class' => 'index',
                /*'modules' => '[1,29,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,21,22,24,25,26,27,28,20]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'parent_id' => 1,
                'name' => 'مراکز فروش',
                'type' => 'page',
                'route_uri' => '_16.aspx',
                'route_name' => 'site.sellers',
                'css_class' => 'sellers',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'parent_id' => 1,
                'name' => 'گارانتی های معتبر',
                'type' => 'page',
                'route_uri' => '_17.aspx',
                'route_name' => 'site.guaranties',
                'css_class' => 'guaranties',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 4,
                'parent_id' => 1,
                'name' => 'لیست محصولات بر اساس دسته بندی',
                'type' => 'category',
                'route_uri' => 'sc_{category_id}.aspx',
                'route_name' => 'site.category.products',
                'css_class' => 'category-products',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 5,
                'parent_id' => 4,
                'name' => 'لیست محصولات بر اساس برند - دسته بندی',
                'type' => 'page',
                'route_uri' => 'sc_{category_id}_{brand_id}.aspx',
                'route_name' => 'site.category.brand.products',
                'css_class' => 'category-brand-products',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 6,
                'parent_id' => 8,
                'name' => 'فروشگاه',
                'type' => 'page',
                'route_uri' => 'seller-information-{seller_alias}.aspx',
                'route_name' => 'site.seller',
                'css_class' => 'seller',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 7,
                'parent_id' => 2,
                'name' => 'فروشگاه های استان',
                'type' => 'page',
                'route_uri' => 'sl_{state_id}_0.aspx',
                'route_name' => 'site.state.sellers',
                'css_class' => 'state-sellers',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 8,
                'parent_id' => 7,
                'name' => 'فروشگاه های شهر',
                'type' => 'page',
                'route_uri' => 'sl_{state_id}_{city_id}.aspx',
                'route_name' => 'site.city.sellers',
                'css_class' => 'city-sellers',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 9,
                'parent_id' => 3,
                'name' => 'گارانتی',
                'type' => 'page',
                'route_uri' => 'g_{guaranty_id}.aspx',
                'route_name' => 'site.guaranty',
                'css_class' => 'guaranty',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 10,
                'parent_id' => 9,
                'name' => 'لیست قیمت محصولات گارانتی',
                'type' => 'page',
                'route_uri' => 'product_{guaranty_id}_{guaranty_alias}.aspx',
                'route_name' => 'site.guaranty.prices',
                'css_class' => 'guaranty-prices',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 11,
                'parent_id' => 6,
                'name' => 'لیست قیمت محصولات فروشگاه',
                'type' => 'page',
                'route_uri' => 'all2_p_s_{seller_alias}.aspx',
                'route_name' => 'site.seller.prices',
                'css_class' => 'seller-prices',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 12,
                'parent_id' => 13,
                'name' => 'لیست قیمت کالای',
                'type' => 'product',
                'route_uri' => 'allprice_{product_id}_{product_aliases}.aspx',
                'route_name' => 'site.product.prices',
                'css_class' => 'product-prices',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 13,
                'parent_id' => 4,
                'name' => 'محصول',
                'type' => 'product',
                'route_uri' => 'p_{product_id}.aspx',
                'route_name' => 'site.product',
                'css_class' => 'product',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 14,
                'parent_id' => 1,
                'name' => 'کالاهای دیجیتال پربازدید',
                'type' => 'page',
                'route_uri' => 'morevisitedproduct.aspx',
                'route_name' => 'site.morevisited.products',
                'css_class' => 'morevisited-products',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 15,
                'parent_id' => 1,
                'name' => 'لیست کامل جدیدترین کالاهای دیجیتال',
                'type' => 'page',
                'route_uri' => 'newestproducts.aspx',
                'route_name' => 'site.news.products',
                'css_class' => 'news-products',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 16,
                'parent_id' => 13,
                'name' => 'تصاویر کالای',
                'type' => 'product',
                'route_uri' => 'pproduct_{product_id}.aspx',
                'route_name' => 'site.product.images',
                'css_class' => 'product-images',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 17,
                'parent_id' => 1,
                'name' => 'محصولات بروز شده',
                'type' => 'page',
                'route_uri' => 'upproducts.aspx',
                'route_name' => 'site.updated.products',
                'css_class' => 'updated-products',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 18,
                'parent_id' => 1,
                'name' => 'فروشگاه های بروز شده',
                'type' => 'page',
                'route_uri' => 'productlist.aspx',
                'route_name' => 'site.seller.products',
                'css_class' => 'seller-products',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 19,
                'parent_id' => 4,
                'name' => 'لیست قیمت',
                'type' => 'page',
                'route_uri' => 'price-list_{category_id}_{category_alias}.aspx',
                'route_name' => 'site.category.prices',
                'css_class' => 'category-prices',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 20,
                'parent_id' => 4,
                'name' => 'لیست قیمت',
                'type' => 'page',
                'route_uri' => 'price-list_{category_id}_{brand_id}_{categorybrand_aliases}.aspx',
                'route_name' => 'site.category.brand.prices',
                'css_class' => 'category-brand-prices',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 21,
                'parent_id' => null,
                'name' => 'صفحه مورد نظر یافت نشد!',
                'type' => '404',
                'route_uri' => '',
                'route_name' => '',
                'css_class' => '404',
                /*'modules' => '[1,2,3,4,5,6,15,18,19,28]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 22,
                'parent_id' => 1,
                'name' => 'کنترل پنل فروشنده',
                'type' => 'page',
                'route_uri' => 'seller',
                'route_name' => 'seller.index',
                'css_class' => 'seller-index',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 23,
                'parent_id' => 1,
                'name' => 'کنترل پنل کاربر',
                'type' => 'page',
                'route_uri' => 'user',
                'route_name' => 'user.index',
                'css_class' => 'user-index',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 24,
                'parent_id' => 1,
                'name' => 'ورود',
                'type' => 'page',
                'route_uri' => 'login',
                'route_name' => 'login',
                'css_class' => 'login',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 25,
                'parent_id' => 1,
                'name' => 'عضویت',
                'type' => 'page',
                'route_uri' => 'register',
                'route_name' => 'register',
                'css_class' => 'register',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 26,
                'parent_id' => 1,
                'name' => 'بازیابی رمز عبور',
                'type' => 'page',
                'route_uri' => 'password/reset',
                'route_name' => 'password.request',
                'css_class' => 'password-request',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 27,
                'parent_id' => 1,
                'name' => 'جستجوی کالا',
                'type' => 'page',
                'route_uri' => 'search_result.aspx',
                'route_name' => 'site.search',
                'css_class' => 'site-search',
                /*'modules' => '[1,28,19,18,2,3,4,5,6,7,8,9,10,11,12,13,14,15,17,23,22]',
                'bannerservices' => '[]',*/
                'status' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
        DB::statement("SET foreign_key_checks=1");

        // Fix tree
        Page::fixTree();
    }
}
