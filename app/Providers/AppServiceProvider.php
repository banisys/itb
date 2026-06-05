<?php

namespace App\Providers;

use App\Models\Ad;
use App\Models\ApiSetting;
use App\Models\Bank;
use App\Models\Banner;
use App\Models\BannerService;
use App\Models\Bot;
use App\Models\Brand;
use App\Models\Category;
use App\Models\CategoryCField;
use App\Models\CField;
use App\Models\City;
use App\Models\Comment;
use App\Models\Document;
use App\Models\File;
use App\Models\Guaranty;
use App\Models\ItTakhfifBanner;
use App\Models\Link;
use App\Models\Membership;
use App\Models\MembershipService;
use App\Models\Menu;
use App\Models\Message;
use App\Models\Module;
use App\Models\Notify;
use App\Models\Order;
use App\Models\Page;
use App\Models\Payment;
use App\Models\Price;
use App\Models\Product;
use App\Models\ProductBot;
use App\Models\ReportSetting;
use App\Models\Role;
use App\Models\SbProduct;
use App\Models\Seller;
use App\Models\Setting;
use App\Models\SliderService;
use App\Models\SpecialSuggestion;
use App\Models\State;
use App\Models\Tag;
use App\Models\Task;
use App\Models\UrlMeta;
use App\Models\User;
use App\Models\UserReport;
use App\Models\Violation;
use App\Models\Widget;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Relations\Relation;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
//        if ($this->app->isLocal()) {
//            //
//        }
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Relation::morphMap([
            'setting' => Setting::class,
            'page' => Page::class,
            'widget' => Widget::class,
            'specialsuggestion' => SpecialSuggestion::class,
            'module' => Module::class,
            'menu' => Menu::class,
            'task' => Task::class,
            'user' => User::class,
            'seller' => Seller::class,
            'role' => Role::class,
            'notify' => Notify::class,
            'urlmeta' => UrlMeta::class,
            'product' => Product::class,
            'category' => Category::class,
            'categorycfield' => CategoryCField::class,
            'brand' => Brand::class,
            'guaranty' => Guaranty::class,
            'price' => Price::class,
            'violation' => Violation::class,
            'cfield' => CField::class,
            'tag' => Tag::class,
            'bot' => Bot::class,
            'productbot' => ProductBot::class,
            'comment' => Comment::class,
            'message' => Message::class,
            'userreport' => UserReport::class,
            'order' => Order::class,
            'payment' => Payment::class,
            'membershipservice' => MembershipService::class,
            'bannerservice' => BannerService::class,
            'sliderservice' => SliderService::class,
            'apisetting' => ApiSetting::class,
            'link' => Link::class,
            'membership' => Membership::class,
            'banner' => Banner::class,
            'bank' => Bank::class,
            'state' => State::class,
            'city' => City::class,
            'file' => File::class,
            'document' => Document::class,
            'ad' => Ad::class,
            'it-takhfif' => ItTakhfifBanner::class,
            'sbproduct' => SbProduct::class,
            'report-setting' => ReportSetting::class
        ]);

        Validator::extend('unique_mobile', function ($attribute, $value, $parameters, $validator) {
            $count = User::select('id')
                ->where('mobile', $value)
                ->where('active_mobile', 1)
                ->count();

            return $count == 0;
        });

    }
}
