<?php

use \App\Helpers\Helper;
use Illuminate\Support\Facades\Auth;

function getActive($views)
{
    return Helper::isViewsLikeCurrent($views) ? 'active' : '';
}

function getVisible($views)
{
    return Helper::isViewsLikeCurrent($views) ? 'show' : 'hide';
}

$user = Auth::user();
?>
<div class="container-fluid" id="sidebar-accordion">
    <div class="list-group list-group-flush">

        {{-- home --}}
        <a href="{{ route('admin.index') }}" class="list-group-item list-group-item-action">
            <i class="fa fa-home"></i>@lang('Home')
        </a>

        {{-- dashboard --}}
        <a href="#" class="list-group-item list-group-item-action" data-toggle="collapse"
           data-target="#dashboard"
           aria-expanded="false"
           aria-controls="dashboard"><i class="fa fa-dashboard"></i>@lang('Dashboard')</a>
        <div id="dashboard"
             class="collapse {{ getVisible(['pages', 'widgets', 'menus', 'cache/delete-full', 'cache/delete-widgets']) }}"
             data-parent="#sidebar-accordion">
            @can('_list', 'App\Models\Page')
                <a class="list-group-item list-group-item-action {{ getActive(['pages']) }}"
                   href="{{ route('admin.pages.index') }}">@lang('Pages')</a>
            @endcan
            @can('_list', 'App\Models\Widget')
                <a class="list-group-item list-group-item-action {{ getActive(['widgets']) }}"
                   href="{{ route('admin.widgets.index') }}">@lang('Widgets')</a>
            @endcan
            @can('_list', 'App\Models\Menu')
                <a class="list-group-item list-group-item-action {{ getActive(['menus']) }}"
                   href="{{ route('admin.menus.index') }}">@lang('Menus')</a>
            @endcan
            @can('_list', 'App\Models\FooterItem')
                <a class="list-group-item list-group-item-action"
                   href="{{ route('admin.footer.items') }}">@lang('Footer items')</a>
            @endcan
            @can('delete', 'App\Models\CacheKey')
                <a class="list-group-item list-group-item-action"
                   href="{{ route('admin.cachekeys.delete-full') }}">@lang('Full Cache Clear')</a>
            @endcan
        </div>

        {{-- CRM --}}
        @if ($user->can('dashboard', 'App\Models\Crm') || $user->can('_list', 'App\Models\CrmFile') || $user->can('view', 'App\Models\Calendar')
            || $user->can('_list', 'App\Models\ItTakhfifService'))
            <a href="#" class="list-group-item list-group-item-action" data-toggle="collapse"
               data-target="#CRM" aria-expanded="false"
               aria-controls="CRM"><i class="fa fa-leaf"></i>@lang('CRM')
            </a>
            <div id="CRM"
                 class="collapse {{ getVisible(['crm', 'crm-files', 'calendar', 'it-takhfif-services']) }}"
                 data-parent="#sidebar-accordion">
                @can('dashboard', 'App\Models\Crm')
                    <a class="list-group-item list-group-item-action {{ getActive(['crm']) }}"
                       href="{{ route('admin.crm.index') }}/spa/index">@lang('داشبورد CRM')</a>
                @endcan
                @can('_list', 'App\Models\CrmFile')
                    <a class="list-group-item list-group-item-action {{ getActive(['crm-files']) }}"
                       href="{{ route('admin.crm-files.index') }}">@lang('CRM Files')</a>
                @endcan
                @can('view', 'App\Models\Calendar')
                    <a class="list-group-item list-group-item-action {{ getActive(['calendar']) }}"
                       href="{{ route('admin.calendar.index') }}">@lang('Calendar')</a>
                @endcan
                @can('_list', 'App\Models\StoreRelation')
                    <a class="list-group-item list-group-item-action {{ getActive(['store-relations']) }}"
                       href="{{ route('admin.store-relations.index') }}">ارتباطات کارشناسان فروش</a>
                @endcan
                @can('_list', 'App\Models\ItTakhfifService')
                    <a class="list-group-item list-group-item-action {{ getActive(['it-takhfif-services']) }}"
                       href="{{ route('admin.it-takhfif-services.index') }}">قرارداد های آی تی تخفیف</a>
                @endcan
            </div>
        @endif

        {{-- userManagement --}}
        @if ($user->can('_list', 'App\Models\User') ||
            ($user->can('_list', 'App\Models\Seller') && $user->can('view', 'App\Models\Seller')) ||
            $user->can('_list', 'App\Models\UserAction') || $user->can('_list', 'App\Models\Role') ||
            $user->can('_list', 'App\Models\Violation') || $user->can('_list', 'App\Models\SalesExpert') ||
            $user->can('_list', 'App\Models\Document'))
            <a href="#" class="list-group-item list-group-item-action" data-toggle="collapse"
               data-target="#userManagement" aria-expanded="false"
               aria-controls="userManagement"><i class="fa fa-users"></i>@lang('User Management')
            </a>
            <div id="userManagement"
                 class="collapse {{ getVisible(['users', 'sellers', 'user-actions', 'roles', 'violations', 'careers']) }}"
                 data-parent="#sidebar-accordion">
                @can('_list', 'App\Models\User')
                    <a class="list-group-item list-group-item-action {{ getActive(['users']) }}"
                       href="{{ route('admin.users.index') }}">@lang('Users')</a>
                @endcan
                @if($user->can('_list', 'App\Models\Seller') && $user->can('view', 'App\Models\Seller'))
                    <a class="list-group-item list-group-item-action {{ getActive(['sellers']) }}"
                       href="{{ route('admin.sellers.index') }}">@lang('Sellers')</a>
                @endif
                @can('_list', 'App\Models\Document')
                    <a class="list-group-item list-group-item-action {{ getActive(['document']) }}"
                       href="{{ route('admin.index') }}/documents">اسناد و مدارک</a>
                @endcan
                {{--
                @can('_list', 'App\Models\UserAction')
                    <a class="list-group-item list-group-item-action {{ getActive(['user-actions']) }}"
                       href="{{ route('admin.user-actions.index') }}">@lang('User Actions')</a>
                @endcan
                --}}
                @can('_list', 'App\Models\Role')
                    <a class="list-group-item list-group-item-action {{ getActive(['roles']) }}"
                       href="{{ route('admin.roles.index') }}">@lang('Roles')</a>
                @endcan
                @can('_list', 'App\Models\Violation')
                    <a class="list-group-item list-group-item-action {{ getActive(['violations']) }}"
                       href="{{ route('admin.violations.index') }}">@lang('Violations')</a>
                @endcan
                @can('_list', 'App\Models\SalesExpert')
                    <a class="list-group-item list-group-item-action {{ getActive(['sales-expert']) }}"
                       href="{{ route('admin.index') }}/sales-experts">کارشناسان فروش</a>
                @endcan
                @can('_list', 'App\Models\Career')
                    <a class="list-group-item list-group-item-action {{ getActive(['careers']) }}"
                       href="{{ route('admin.careers.index') }}">رزومه های همکاری</a>
                @endcan
                @can('_list', 'App\Models\TicketingGroup')
                    <a class="list-group-item list-group-item-action {{ getActive(['TicketingGroup']) }}"
                       href="{{ route('admin.ticketing-groups.index') }}">گروه های پشتیبانی</a>
                @endcan
                @can('_list', 'App\Passage')
                    <a class="list-group-item list-group-item-action {{ getActive(['Passage']) }}"
                       href="{{ route('admin.passages.index') }}"> لیست پاساژ ها</a>
                @endcan
            </div>
        @endif


        {{-- SEO --}}
        @if ($user->can('_list', 'App\Models\UrlMeta'))
            <a href="#" class="list-group-item list-group-item-action" data-toggle="collapse"
               data-target="#SEO" aria-expanded="false"
               aria-controls="SEO"><i
                        class="fa fa-line-chart"></i>@lang('SEO')</a>
            <div id="SEO"
                 class="collapse {{ getVisible(['url-metas', 'category-url-metas',
                    'category-prices-url-metas', 'category-brand-url-metas', 'category-brand-prices-url-metas']) }}"
                 data-parent="#sidebar-accordion">
                @can('_list', 'App\Models\UrlMeta')
                    <a class="list-group-item list-group-item-action {{ getActive(['url-metas']) }}"
                       href="{{ route('admin.url-metas.index') }}">@lang('All Metas')</a>
                    <a class="list-group-item list-group-item-action {{ getActive(['category-url-metas']) }}"
                       href="{{ route('admin.category-url-metas.index') }}">@lang('Categories Meta')</a>
                    <a class="list-group-item list-group-item-action {{ getActive(['category-prices-url-metas']) }}"
                       href="{{ route('admin.category-prices-url-metas.index') }}">@lang('Category Prices Meta')</a>
                    <a class="list-group-item list-group-item-action {{ getActive(['category-brand-url-metas']) }}"
                       href="{{ route('admin.category-brand-url-metas.index') }}">@lang('Category Brand Meta')</a>
                    <a class="list-group-item list-group-item-action {{ getActive(['category-brand-prices-url-metas']) }}"
                       href="{{ route('admin.category-brand-prices-url-metas.index') }}">@lang('Category Brand Prices Meta')</a>
                @endcan
            </div>
        @endif


        {{-- productManagement --}}
        @if ($user->can('_list', 'App\Models\Category') ||
            $user->can('_list', 'App\Models\Brand') ||
            $user->can('_list', 'App\Models\Product') ||
            $user->can('_list', 'App\Models\Guaranty') ||
            $user->can('_list', 'App\Models\Price') ||
            $user->can('_list', 'App\Models\CField') ||
            $user->can('_list', 'App\Models\Unit') ||
            $user->can('_list', 'App\Models\ProductVariableGroup')
            )
            <a href="#" class="list-group-item list-group-item-action" data-toggle="collapse"
               data-target="#productManagement" aria-expanded="false"
               aria-controls="productManagement"><i
                        class="fa fa-cubes"></i>@lang('Product Management')</a>
            <div id="productManagement"
                 class="collapse {{ getVisible(['categories', 'brands', 'products', 'guaranties', 'prices', 'c-fields','duplicate-joining']) }}"
                 data-parent="#sidebar-accordion">
                @can('_list', 'App\Models\Category')
                    <a class="list-group-item list-group-item-action {{ getActive(['categories']) }}"
                       href="{{ route('admin.categories.index') }}">@lang('Categories')</a>
                @endcan
                @can('_list', 'App\Models\Brand')
                    <a class="list-group-item list-group-item-action {{ getActive(['brands']) }}"
                       href="{{ route('admin.brands.index') }}">@lang('Brands')</a>
                @endcan
                @can('_list', 'App\Models\Guaranty')
                    <a class="list-group-item list-group-item-action {{ getActive(['guaranties']) }}"
                       href="{{ route('admin.guaranties.index') }}">@lang('Guaranties')</a>
                @endcan
                @can('_list', 'App\Models\Product')
                    <a class="list-group-item list-group-item-action {{ getActive(['products']) }}"
                       href="{{ route('admin.products.index') }}">@lang('Products')</a>
                @endcan
                @can('duplicate-joining', 'App\Models\Product')
                    <a class="list-group-item list-group-item-action {{ getActive(['duplicate-joining']) }}"
                       href="{{ route('admin.duplicate-joining') }}">ادغام محصولات</a>
                @endcan
                @can('_list', 'App\Models\Price')
                    <a class="list-group-item list-group-item-action {{ getActive(['prices']) }}"
                       href="{{ route('admin.prices.index') }}">@lang('Products Prices')</a>
                @endcan
                @can('_list', 'App\Models\CField')
                    <a class="list-group-item list-group-item-action {{ getActive(['c-fields']) }}"
                       href="{{ route('admin.c-fields.index') }}">اتریبیوت ها</a>
                @endcan
                @can('_list', 'App\Models\Unit')

                    <a class="list-group-item list-group-item-action {{ getActive(['units']) }}"
                       href="{{ route('admin.units.index') }}">واحدها در اتریبیوت ها</a>

                    {{--{{ getActive(['units']) }}--}}

                    <a class="list-group-item list-group-item-action {{ getActive(['c-field-values']) }}"
                       href="{{ route('admin.c-field-values.index') }}">مقادیر در اتریبیوت ها</a>

                @endcan
                @can('_list', 'App\Models\ProductVariableGroup')
                    <a class="list-group-item list-group-item-action {{ getActive(['product-variables']) }}"
                       href="{{ route('admin.product-variables.index') }}">متغیر ها در محصولات</a>
                @endcan
            </div>
        @endif

        {{-- Bot Management --}}
        @if ($user->can('_list', 'App\Bot') || $user->can('_list', 'App\SbBot') ||
            $user->can('_list', 'App\SbProduct'))
            <a href="#" class="list-group-item list-group-item-action" data-toggle="collapse"
               data-target="#botManagement" aria-expanded="false"
               aria-controls="botManagement"><i
                        class="fa fa-android"></i>مدیریت ربات ها</a>
            <div id="botManagement" class="collapse
                 {{ getVisible(['bots', 'sb-bots', 'sb-products']) }}"
                 data-parent="#sidebar-accordion">

                @can('_list', 'App\Models\Bot')
                    <a class="list-group-item list-group-item-action {{ getActive(['bots']) }}"
                       href="{{ route('admin.bots.index') }}">ربات های قیمت خوان</a>
                @endcan
                @can('_list', 'App\Models\SbBot')
                    <a class="list-group-item list-group-item-action {{ getActive(['sb-bots']) }}"
                       href="{{ route('admin.sb-bots.index') }}">ربات های سایت خوان</a>
                @endcan
                @can('_list', 'App\Models\SbProduct')
                    <a class="list-group-item list-group-item-action {{ getActive(['sb-products']) }}"
                       href="{{ route('admin.sb-products.index') }}">کالاهای سایت ها</a>
                @endcan
                {{-- @can('_list', 'App\Models\SbProduct') --}}
                    <a class="list-group-item list-group-item-action {{ getActive(['bots']) }}"
                       href="{{ route('admin.prompts.index') }}">پرامپت ها</a>

                    <a class="list-group-item list-group-item-action {{ getActive(['bots']) }}"
                       href="{{ route('admin.crawl.resources.index') }}">منابع کراول</a>
                {{-- @endcan --}}
            </div>
        @endif

        {{-- messageManagement --}}
        @if ($user->can('_list', 'App\Models\Comment') || $user->can('_list', 'App\Models\Message') ||
            $user->can('_list', 'App\Models\UserReport') || $user->can('_list', 'App\Models\ContactFaq') ||
            $user->can('_list', 'App\Models\SiteFaq') || $user->can('_list', 'App\Models\UserReport'))
            <a href="#" class="list-group-item list-group-item-action" data-toggle="collapse"
               data-target="#messageManagement" aria-expanded="false"
               aria-controls="messageManagement"><i
                        class="fa fa-wechat"></i>@lang('Message Management')</a>
            <div id="messageManagement"
                 class="collapse {{ getVisible(['comments', 'messages', 'user-reports', 'contact-faqs', 'site-faqs']) }}"
                 data-parent="#sidebar-accordion">
                @can('_list', 'App\Models\Comment')
                    <a class="list-group-item list-group-item-action {{ getActive(['comments']) }}"
                       href="{{ route('admin.comments.index') }}">@lang('Comments')
                    </a>
                @endcan
                @can('_list', 'App\Models\Message')
                    <a class="list-group-item list-group-item-action {{ getActive(['messages']) }}"
                       href="{{ route('admin.messages.index') }}">@lang('Messages')
                    </a>
                @endcan
                @can('_list', 'App\Models\UserReport')
                    <a class="list-group-item list-group-item-action {{ getActive(['user-reports']) }}"
                       href="{{ route('admin.user-reports.index') }}">تخلفات گزارش شده
                    </a>
                @endcan
                @can('_list', 'App\Models\ContactFaq')
                    <a class="list-group-item list-group-item-action {{ getActive(['contact-faqs']) }}"
                       href="{{ route('admin.contact-faqs.index') }}">@lang('Contact Faqs')
                    </a>
                @endcan
                @can('_list', 'App\Models\SiteFaq')
                    <a class="list-group-item list-group-item-action {{ getActive(['site-faqs']) }}"
                       href="{{ route('admin.site-faqs.index') }}">@lang('Site Faqs')
                    </a>
                @endcan
            </div>
        @endif
        {{-- financialManagement --}}
        @if ($user->can('_list', 'App\Models\Order')
                    || $user->can('_list', 'App\Models\Transaction')
                    || $user->can('_list', 'App\Models\DiscountCode')
                    || $user->can('_list', 'App\Models\Invoice')
                    || $user->can('_list', 'App\Models\SellerService')
            )
            <a href="#" class="list-group-item list-group-item-action" data-toggle="collapse"
               data-target="#financialManagement" aria-expanded="false"
               aria-controls="financialManagement"><i
                        class="fa fa-money"></i>@lang('Financial Management')</a>
            <div id="financialManagement"
                 class="collapse {{ getVisible([
                        'orders', 'payments', 'membership-services',
                        'banner-services','seller-services','discount-codes',
                        'discount-code-logs','invoices'
                    ]) }}"
                 data-parent="#sidebar-accordion">
                @can('_list', 'App\Models\Order')
                    <a class="list-group-item list-group-item-action {{ getActive(['orders']) }}"
                       href="{{ route('admin.orders.index') }}">@lang('Orders') (old)</a>
                @endcan
                @can('_list', 'App\Models\SellerBankService')
                    <a class="list-group-item list-group-item-action {{ getActive(['seller-bank-services']) }}"
                       href="{{ route('admin.seller-bank-services.index') }}">@lang('Seller Bank Services')</a>
                @endcan
                @can('_list', 'App\Models\SellerService')
                    <a class="list-group-item list-group-item-action {{ getActive(['seller-services']) }}"
                       href="{{ route('admin.seller-services.index') }}">@lang('Seller Service')</a>
                @endcan

                @can('_list', 'App\Models\Invoice')
                    <a class="list-group-item list-group-item-action {{ getActive(['invoices']) }}"
                       href="{{ route('admin.invoices.index') }}">@lang('Invoice') (new)</a>
                @endcan
                @can('_list', 'App\Models\SellerPayment')
                    <a class="list-group-item list-group-item-action {{ getActive(['seller-payments']) }}"
                       href="{{ route('admin.seller-payments.index') }}">@lang('Seller Payments')</a>
                @endcan
                @can('_list', 'App\Models\DiscountCode')
                    <a class="list-group-item list-group-item-action {{ getActive(['discount-codes']) }}"
                       href="{{ route('admin.discount-codes.index') }}">@lang('Discount Code')</a>
                    <a class="list-group-item list-group-item-action {{ getActive(['discount-code-logs']) }}"
                       href="{{ route('admin.discount-code-logs.index') }}">@lang('Discount Code Log')</a>
                @endcan
                @can('_list', 'App\Models\Transaction')
                    <a class="list-group-item list-group-item-action {{ getActive(['transactions']) }}"
                       href="{{ route('admin.transactions.index') }}">آگهی ها</a>
                @endcan
            </div>
        @endif

        {{-- linkManagement --}}
        @if ($user->can('_list', 'App\Models\Link') || $user->can('_list', 'App\Models\LinkCategory'))
            <a href="#" class="list-group-item list-group-item-action" data-toggle="collapse"
               data-target="#linkManagement" aria-expanded="false"
               aria-controls="linkManagement"><i class="fa fa-link"></i>@lang('Links Management')
            </a>

            <div id="linkManagement" class="collapse {{ getVisible(['links', 'link-categories']) }}"
                 data-parent="#sidebar-accordion">
                @can('_list', 'App\Models\Link')
                    <a class="list-group-item list-group-item-action {{ getActive(['links']) }}"
                       href="{{ route('admin.links.index') }}">@lang('Links')</a>
                @endcan
                @can('_list', 'App\Models\LinkCategory')
                    <a class="list-group-item list-group-item-action {{ getActive(['link-categories']) }}"
                       href="{{ route('admin.link-categories.index') }}">@lang('Link Categories')</a>
                @endcan
            </div>
        @endif


        {{-- baseInformation --}}
        @if ($user->can('_list', 'App\Models\File') ||
            $user->can('_list', 'App\Models\Membership') || $user->can('_list', 'App\Models\Banner') ||
            $user->can('_list', 'App\Models\Bank') || $user->can('_list', 'App\Models\State') ||
            $user->can('_list', 'App\Models\City') || $user->can('_list', 'App\Models\Setting'))
            <a href="#" class="list-group-item list-group-item-action" data-toggle="collapse"
               data-target="#baseInformation" aria-expanded="false"
               aria-controls="baseInformation"><i class="fa fa-cogs"></i>@lang('Basic Information')
            </a>
            <div id="baseInformation"
                 class="collapse {{ getVisible(['files', 'memberships', 'banners', 'banks', 'states', 'cities', 'top-banner', 'settings', 'phpinfo', ]) }}"
                 data-parent="#sidebar-accordion">
                @can('_list', 'App\Models\Setting')
                    <a class="list-group-item list-group-item-action {{ getActive(['settings']) }}"
                       href="{{ route('admin.settings.index') }}">@lang('Settings')</a>
                    <a class="list-group-item list-group-item-action {{ getActive(['phpinfo']) }}"
                       href="{{ route('admin.settings.phpinfo') }}" target="_blank">@lang('phpinfo')</a>
                @endcan
                @can('_list','App\Models\TopBanner')
                    <a class="list-group-item list-group-item-action {{ getActive(['top-banner']) }}"
                       href="{{ route('admin.top-banners.index') }}">بنر بالای صفحه</a>
                @endcan
                @can('_list', 'App\Models\File')
                    <a class="list-group-item list-group-item-action {{ getActive(['files']) }}"
                       href="{{ route('admin.files.index') }}">@lang('Media Manager')</a>
                @endcan
                @can('_list', 'App\Models\Membership')
                    <a class="list-group-item list-group-item-action {{ getActive(['memberships']) }}"
                       href="{{ route('admin.memberships.index') }}">@lang('Memberships Prices')</a>
                @endcan
                @can('_list', 'App\Models\Banner')
                    <a class="list-group-item list-group-item-action {{ getActive(['banners']) }}"
                       href="{{ route('admin.banners.index') }}">@lang('Banners Prices')</a>
                @endcan
                @can('_list', 'App\Models\Bank')
                    <a class="list-group-item list-group-item-action {{ getActive(['banks']) }}"
                       href="{{ route('admin.banks.index') }}">@lang('Banks')</a>
                @endcan
                @can('_list', 'App\Models\State')
                    <a class="list-group-item list-group-item-action {{ getActive(['states']) }}"
                       href="{{ route('admin.states.index') }}">@lang('States')</a>
                @endcan
                @can('_list', 'App\Models\City')
                    <a class="list-group-item list-group-item-action {{ getActive(['cities']) }}"
                       href="{{ route('admin.cities.index') }}">@lang('Cities')</a>
                @endcan
            </div>
        @endif

        @if (
            $user->can('tech-workers', 'App\Models\Report') ||
            $user->can('sale-workers', 'App\Models\Report') ||
            $user->can('tech-workers-chart', 'App\Models\Report') ||
            $user->can('_list', 'App\Models\SmsLog') ||
            $user->can('_list', 'App\Models\ReportSetting')
        )
            <a href="#" class="list-group-item list-group-item-action" data-toggle="collapse"
               data-target="#reports" aria-expanded="false"
               aria-controls="reports"><i class="it it-specificities"></i>گزارشات
            </a>
            <div id="reports"
                 class="collapse {{ getVisible([
                        'tech-workers', 'sale-workers',
                        'sales-chart','report-settings',
                        'tech-workers-chart','tech-workers-my-chart'
                    ]) }}"
                 data-parent="#sidebar-accordion">
                @can('_list', 'App\Models\ReportSetting')
                    <a class="list-group-item list-group-item-action {{ getActive(['report-settings']) }}"
                       href="{{ route('admin.report-settings.index') }}">تنظیمات</a>
                @endcan
                @can('tech-workers', 'App\Models\Report')
                    <a class="list-group-item list-group-item-action {{ getActive(['tech-workers']) }}"
                       href="{{ route('admin.reports.tech-workers') }}">کارشناسان فنی</a>
                @endcan
                @can('tech-workers-chart', 'App\Models\Report')
                    <a class="list-group-item list-group-item-action {{ getActive(['tech-workers-chart']) }}"
                       href="{{ route('admin.reports.tech-workers-chart') }}">عملکرد کارشناسان فنی</a>
                @endcan
                @can('onlyown', 'App\Models\Report')
                    <a class="list-group-item list-group-item-action {{ getActive(['tech-workers-my-chart']) }}"
                       href="{{ route('admin.reports.tech-workers-my-chart') }}">عملکرد فنی من</a>
                @endcan
                @can('sale-workers', 'App\Models\Report')
                    <a class="list-group-item list-group-item-action {{ getActive(['sale-workers']) }}"
                       href="{{ route('admin.reports.sale-workers') }}">کارشناسان فروش</a>
                @endcan
                @can('sales-chart', 'App\Models\Report')
                    <a class="list-group-item list-group-item-action {{ getActive(['sales-chart']) }}"
                       href="{{ route('admin.reports.sales-chart') }}">عملکرد فروش</a>
                @endcan
            </div>
        @endif

        @if ($user->can('_list', 'App\Models\SmsLog'))
            <a href="#" class="list-group-item list-group-item-action" data-toggle="collapse"
               data-target="#logs" aria-expanded="false"
               aria-controls="logs"><i class="it it-specificities"></i> لاگ ها
            </a>
            <div id="logs"
                 class="collapse {{ getVisible(['sms-logs']) }}"
                 data-parent="#sidebar-accordion">
                @can('_list', 'App\Models\SmsLog')
                    <a class="list-group-item list-group-item-action {{ getActive(['sms-logs']) }}"
                       href="{{ route('admin.sms-logs.index') }}">پیامک</a>
                @endcan
            </div>
        @endif

        @if (
                $user->can('view', 'App\Models\Metas') ||
                $user->can('view', 'App\Models\FindReplace') ||
                $user->can('view', 'App\Models\KeywordResearch') ||
                $user->can('view', 'App\Models\Digikala')
            )
            <a href="#" class="list-group-item list-group-item-action" data-toggle="collapse"
               data-target="#laboratory" aria-expanded="false"
               aria-controls="laboratory"><i class="it it-bot-icon-75"></i>آزمایشگاه
            </a>
            <div id="laboratory"
                 class="collapse {{ getVisible(['metas','find-replace','keyword-research','read','accessibility']) }}"
                 data-parent="#sidebar-accordion">
                @can('view', 'App\Models\Metas')
                    <a class="list-group-item list-group-item-action {{ getActive(['metas']) }}"
                       href="{{ route('admin.laboratory.metas.index') }}">اصلاح متاها</a>
                @endcan
                @can('view', 'App\Models\FindReplace')
                    <a class="list-group-item list-group-item-action {{ getActive(['find-replace']) }}"
                       href="{{ route('admin.laboratory.find-replace.index') }}">جایگزینی یک عبارت</a>
                @endcan
                @can('view', 'App\Models\KeywordResearch')
                    <a class="list-group-item list-group-item-action {{ getActive(['keyword-research']) }}"
                       href="{{ route('admin.laboratory.keyword-research.index') }}">کیورد ریسرچ</a>
                @endcan
                @can('view', 'App\Models\Digikala')
                    <a class="list-group-item list-group-item-action {{ getActive(['read']) }}"
                       href="{{ route('admin.read.index') }}">بروز رسانی از دیجی کالا</a>
                @endcan
                @can('_list', 'App\Models\Accessibility')
                    <a class="list-group-item list-group-item-action {{ getActive(['accessibility']) }}"
                       href="{{ route('admin.laboratory.accessibility.index') }}">تست دسترسی ها</a>
                @endcan
            </div>
        @endif

        {{-- logout --}}
        <a href="{{ route('admin.logout') }}" class="list-group-item list-group-item-action">
            <i class="fa fa-power-off"></i>@lang('Exit')
        </a>
    </div>
</div>
