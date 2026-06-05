<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class CreateRolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_roles', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('description', 350)->nullable();
            $table->text('permissions');

            $table->timestamps();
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
        Schema::dropIfExists('api_roles');
    }

    /**
     * @return void
     */
    protected function populate(): void
    {
        // Insert some stuff
        DB::table('api_roles')->insert([
            [
                'id' => 1,
                'name' => 'مدیر کل',
                'description' => 'اعضای این گروه دسترسی فول به سیستم دارند. این گروه قابل تغییر یا حذف نیست!',
                'permissions' => json_encode([
                    'Setting' =>            ['_list' => 1, 'view' => 1, 'update' => 1],
                    'Page' =>               ['_list' => 1, 'status' => 1, 'view' => 1, 'update' => 1],
                    'Widget' =>             ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'SpecialSuggestion' =>  ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Menu' =>               ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],

                    'User' =>               ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Seller' =>             ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'UserAction' =>         ['_list' => 1, 'view' => 1, 'delete' => 1],
                    'Role' =>               ['_list' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],

                    'Category' =>           ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'CategoryCField' =>     ['_list' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Brand' =>              ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Product' =>            ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Guaranty' =>           ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Price' =>              ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'CField' =>             ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Tag' =>                ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],

                    'Bot' =>                ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],

                    'Message' =>            ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Comment' =>            ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],

                    'Order' =>              ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Payment' =>            ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'MembershipService' =>  ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'BannerService' =>      ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],

                    'Link' =>               ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'LinkCategory' =>       ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],

                    'Membership' =>         ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Banner' =>             ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Bank' =>               ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'State' =>              ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'City' =>               ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],

                    'File' =>               ['_list' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],

                    'CacheKey' =>           ['_list' => 1, 'create' => 1, 'delete' => 1],
                    'CacheFull' =>          ['delete' => 1],
                    'CacheWidget' =>        ['delete' => 1],
                    'CachePage' =>          ['delete' => 1],
                    'CacheSitemap' =>       ['delete' => 1],
                ]),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 2,
                'name' => 'فروشنده',
                'description' => 'اعضای این گروه فقط به پنل فروشندگان دسترسی دارند. این گروه قابل تغییر یا حذف نیست!',
                'permissions' => '{}',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 3,
                'name' => 'کاربر عادی',
                'description' => 'اعضای این گروه فقط به پنل کاربران عادی دسترسی دارند. این گروه قابل تغییر یا حذف نیست!',
                'permissions' => '{}',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 4,
                'name' => 'مهمان',
                'description' => 'بازدیدکنندگان سایت، مادامی که به سایت وارد نشده اند، عضو این گروه هستند. این گروه قابل تغییر یا حذف نیست!',
                'permissions' => '{}',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 5,
                'name' => 'اپراتور',
                'description' => 'کاربران عضو این گروه به تنظیمات حساس دسترسی ندارند.',
                'permissions' => json_encode([
                    'Page' =>               ['_list' => 1, 'status' => 1, 'view' => 1, 'update' => 1],
                    'Widget' =>             ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Menu' =>               ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],

                    'User' =>               ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Seller' =>             ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],

                    'Category' =>           ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'CategoryCField' =>     ['_list' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Brand' =>              ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Product' =>            ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Guaranty' =>           ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'CField' =>             ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Tag' =>                ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],

                    'Message' =>            ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Comment' =>            ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],

                    'Order' =>              ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Payment' =>            ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'MembershipService' =>  ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'BannerService' =>      ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],

                    'Link' =>               ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'LinkCategory' =>       ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],

                    'Membership' =>         ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Banner' =>             ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'Bank' =>               ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'State' =>              ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                    'City' =>               ['_list' => 1, 'status' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],

                    'File' =>               ['_list' => 1, 'view' => 1, 'create' => 1, 'update' => 1, 'delete' => 1],
                ]),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }

}
