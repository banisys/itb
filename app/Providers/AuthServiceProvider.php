<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{

    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Model' => 'App\Policies\ModelPolicy',
        'App\Models\Setting'           => 'App\Policies\SettingPolicy',
        'App\Models\Page'              => 'App\Policies\PagePolicy',
        'App\Models\Widget'            => 'App\Policies\WidgetPolicy',
        'App\Models\SpecialSuggestion' => 'App\Policies\SpecialSuggestionPolicy',
        'App\Models\Menu'              => 'App\Policies\MenuPolicy',

        'App\Models\Crm'               => 'App\Policies\CrmPolicy',
        'App\Models\CrmFile'           => 'App\Policies\CrmFilePolicy',
        'App\Models\Calendar'          => 'App\Policies\CalendarPolicy',
        'App\Models\StoreRelation'     => 'App\Policies\StoreRelationPolicy',
        'App\Models\StoreRelation2'    => 'App\Policies\StoreRelation2Policy',
        'App\Models\Task'              => 'App\Policies\TaskPolicy',

        'App\Models\User'              => 'App\Policies\UserPolicy',
        'App\Models\Seller'            => 'App\Policies\SellerPolicy',
        'App\Models\UserAction'        => 'App\Policies\UserActionPolicy',
        'App\Models\Role'              => 'App\Policies\RolePolicy',
        'App\Models\Notify'            => 'App\Policies\NotifyPolicy',

        'App\Models\UrlMeta'           => 'App\Policies\UrlMetaPolicy',

        'App\Models\Category'          => 'App\Policies\CategoryPolicy',
        //'App\Models\CategoryCField'    => 'App\Policies\CategoryCFieldPolicy',
        'App\Models\Brand'             => 'App\Policies\BrandPolicy',
        'App\Models\Product'           => 'App\Policies\ProductPolicy',
        'App\Models\Faq'               => 'App\Policies\FaqPolicy',
        'App\Models\Guaranty'          => 'App\Policies\GuarantyPolicy',
        'App\Models\Price'             => 'App\Policies\PricePolicy',
        'App\Models\Violation'         => 'App\Policies\ViolationPolicy',
        'App\Models\CField'            => 'App\Policies\CFieldPolicy',
        'App\Models\Tag'               => 'App\Policies\TagPolicy',

        'App\Models\Bot'               => 'App\Policies\BotPolicy',
        'App\Models\ProductBot'        => 'App\Policies\ProductBotPolicy',

        'App\Models\Message'           => 'App\Policies\MessagePolicy',
        'App\Models\Comment'           => 'App\Policies\CommentPolicy',
        'App\Models\UserReport'        => 'App\Policies\UserReportPolicy',

        'App\Models\Order'             => 'App\Policies\OrderPolicy',
        'App\Models\Payment'           => 'App\Policies\PaymentPolicy',
        'App\Models\MembershipService' => 'App\Policies\MembershipServicePolicy',
        'App\Models\BannerService'     => 'App\Policies\BannerServicePolicy',

        'App\Models\Link'              => 'App\Policies\LinkPolicy',
        'App\Models\LinkCategory'      => 'App\Policies\LinkCategoryPolicy',

        'App\Models\Membership'        => 'App\Policies\MembershipPolicy',
        'App\Models\Banner'            => 'App\Policies\BannerPolicy',
        'App\Models\Bank'              => 'App\Policies\BankPolicy',
        'App\Models\State'             => 'App\Policies\StatePolicy',
        'App\Models\City'              => 'App\Policies\CityPolicy',

        'App\Models\CacheKey'          => 'App\Policies\CacheKeyPolicy',
        'App\Models\CacheFull'         => 'App\Policies\CacheFullPolicy',
        'App\Models\CacheWidget'       => 'App\Policies\CacheWidgetPolicy',
        'App\Models\CachePage'         => 'App\Policies\CachePagePolicy',
        'App\Models\CacheSitemap'      => 'App\Policies\CacheSitemapPolicy',

        'App\Models\File'              => 'App\Policies\FilePolicy',

        'App\Models\ProductBotReader'  => 'App\Policies\ProductBotReaderPolicy',
        'App\Models\SellerProduct'     => 'App\Policies\SellerProductPolicy',
        'App\Models\SelectProduct'     => 'App\Policies\SelectProductPolicy',
        'App\Models\PossibilityProduct'=> 'App\Policies\PossibilityProductPolicy',
        'App\Models\CreateProduct'     => 'App\Policies\CreateProductPolicy',
        'App\Models\AssignmentProduct' => 'App\Policies\AssignmentProductPolicy',
        'App\Models\CompleteProduct'   => 'App\Policies\CompleteProductPolicy',

        'App\Models\KeywordResearch'   => 'App\Policies\KeywordResearchPolicy',
        'App\Models\Accessibility'     => 'App\Policies\AccessibilityPolicy',
        'App\Models\SmsLog'            => 'App\Policies\SmsLogPolicy',

        'App\Models\SandboxSeller'     => 'App\Policies\SandboxSellerPolicy',
        'App\Models\FooterItem'        => 'App\Policies\FooterItemPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
