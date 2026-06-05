@extends('layouts.back')

@section('content')
    <h1 class="title">@lang('Home')</h1>

    <div class="row dashboard">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">

                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                            <h5 class="text-primary"><i
                                        class="fa fa-dashboard"></i> @lang('Dashboard')</h5>
                            <ul>
                                @can('_list', 'App\Models\Page')
                                    <li>
                                        <a href="{{ route('admin.pages.index') }}">@lang('Pages')</a>
                                    </li>
                                @endcan
                                @can('_list', 'App\Models\Widget')
                                    <li>
                                        <a href="{{ route('admin.widgets.index') }}">@lang('Widgets')</a>
                                    </li>
                                @endcan
                                @can('_list', 'App\Models\Menu')
                                    <li>
                                        <a href="{{ route('admin.menus.index') }}">@lang('Menus')</a>
                                    </li>
                                @endcan
                                @can('_list', 'App\Models\FooterItem')
                                    <li>
                                        <a href="{{ route('admin.footer.items') }}">@lang('Footer items')</a>
                                    </li>
                                @endcan
                                @can('delete', 'App\Models\CacheKey')
                                    <li>
                                        <a href="{{ route('admin.cachekeys.delete-full') }}">@lang('Full Cache Clear')</a>
                                    </li>
                                @endcan
                                @can('view', 'App\Models\Setting')
                                    <li>
                                        <a href="{{route('admin.widget-settings.index')}}">تنظیمات ویجت ها</a>
                                    </li>
                                @endcan
                                <li>
                                    <a href="{{ route('admin.logout') }}">@lang('Exit')</a>
                                </li>
                            </ul>
                        </div>

                        @if ($user->can('dashboard', 'App\Models\Crm') || $user->can('_list', 'App\Models\CrmFile') ||
                            $user->can('view', 'App\Models\Calendar') || $user->can('_list', 'App\Models\ItTakhfifService'))
                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                <h5 class="text-success"><i
                                            class="fa fa-leaf"></i> @lang('CRM')</h5>
                                <ul>
                                    @can('dashboard', 'App\Models\Crm')
                                        <li>
                                            <a href="{{ route('admin.crm.index') }}/spa/index">@lang('داشبورد CRM')</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\CrmFile')
                                        <li>
                                            <a href="{{ route('admin.crm-files.index') }}">@lang('CRM Files')</a>
                                        </li>
                                    @endcan
                                    @can('view', 'App\Models\Calendar')
                                        <li>
                                            <a href="{{ route('admin.calendar.index') }}">@lang('Calendar')</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\StoreRelation')
                                        <li>
                                            <a href="{{ route('admin.store-relations.index') }}">ارتباطات کارشناسان
                                                فروش</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\ItTakhfifService')
                                        <li>
                                            <a href="{{ route('admin.it-takhfif-services.index') }}">قرارداد های آی تی
                                                تخفیف</a>
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        @endif

                        @if ($user->can('_list', 'App\Models\User') ||
                            ($user->can('_list', 'App\Models\Seller') && $user->can('view', 'App\Models\Seller')) ||
                            $user->can('_list', 'App\Models\UserAction') || $user->can('_list', 'App\Models\Role') ||
                            $user->can('_list', 'App\Models\Violation') || $user->can('_list', 'App\Models\SalesExpert') ||
                            $user->can('_list', 'App\Document') || $user->can('_list', 'App\Career')  ||
                            $user->can('_list', 'App\Passage')
                            )
                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                <h5 class="text-secondary"><i
                                            class="fa fa-users"></i> @lang('User Management')</h5>
                                <ul>
                                    @can('_list', 'App\Models\User')
                                        <li>
                                            <a href="{{ route('admin.users.index') }}">@lang('Users')</a>
                                        </li>
                                    @endcan
                                    @if($user->can('_list', 'App\Models\Seller') && $user->can('view', 'App\Models\Seller'))
                                        <li>
                                            <a href="{{ route('admin.sellers.index') }}">@lang('Sellers')</a>
                                        </li>
                                    @endif
                                    @can('_list', 'App\Models\Document')
                                        <li>
                                            <a href="{{ route('admin.index') }}/documents">اسناد و مدارک</a>
                                            @if ($documents_count)
                                                <span class="badge badge-pill badge-primary ml-1">{{ $documents_count }}</span>
                                            @endif
                                        </li>
                                    @endcan
                                    {{--
                                    @can('_list', 'App\Models\UserAction')
                                        <li>
                                            <a href="{{ route('admin.user-actions.index') }}">@lang('User Actions')</a>
                                        </li>
                                    @endcan
                                    --}}
                                    @can('_list', 'App\Models\Role')
                                        <li>
                                            <a href="{{ route('admin.roles.index') }}">@lang('Roles')</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\Violation')
                                        <li>
                                            <a href="{{ route('admin.violations.index') }}">@lang('Violations')</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\SalesExpert')
                                        <li>
                                            <a href="{{ route('admin.index') }}/sales-experts">کارشناسان فروش</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\Career')
                                        <li>
                                            <a href="{{ route('admin.careers.index') }}">
                                                رزومه های همکاری
                                                @if ($resumes_count)
                                                    <span class="badge badge-pill badge-primary ml-1">{{ $resumes_count }}</span>
                                                @endif
                                            </a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Passage')
                                        <li>
                                            <a href="{{ route('admin.passages.index') }}">
                                                لیست پاساژ ها
                                            </a>
                                        </li>
                                    @endcan

                                </ul>
                            </div>
                        @endif


                        {{-- SEO  --}}
                        @if ($user->can('_list', 'App\Models\UrlMeta'))
                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                <h5 class="text-info"><i
                                            class="fa fa-line-chart"></i> @lang('SEO')
                                </h5>
                                <ul>
                                    @can('_list', 'App\Models\UrlMeta')
                                        <li>
                                            <a href="{{ route('admin.url-metas.index') }}">
                                                @lang('All Metas')</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.category-url-metas.index') }}">
                                                @lang('Categories Meta')</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.category-prices-url-metas.index') }}">
                                                @lang('Category Prices Meta')</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.category-brand-url-metas.index') }}">
                                                @lang('Category Brand Meta')</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.category-brand-prices-url-metas.index') }}">
                                                @lang('Category Brand Prices Meta')</a>
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        @endif

                        {{-- productManagement --}}
                        @if ($user->can('_list', 'App\Models\Category') || $user->can('_list', 'App\Models\Brand') ||
                        $user->can('_list', 'App\Models\Product') || $user->can('_list', 'App\Models\Guaranty') ||
                        $user->can('_list', 'App\Models\Price') ||
                        $user->can('_list', 'App\Models\CField'))
                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                <h5 class="text-success"><i
                                            class="fa fa-cubes"></i> @lang('Product Management')
                                </h5>
                                <ul>
                                    @can('_list', 'App\Models\Category')
                                        <li>
                                            <a href="{{ route('admin.categories.index') }}">@lang('Categories')</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\Brand')
                                        <li>
                                            <a href="{{ route('admin.brands.index') }}">@lang('Brands')</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\Guaranty')
                                        <li>
                                            <a href="{{ route('admin.guaranties.index') }}">@lang('Guaranties')</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\Product')
                                        <li>
                                            <a href="{{ route('admin.products.index') }}">@lang('Products')</a>
                                        </li>
                                    @endcan
                                    @can('duplicate-joining', 'App\Models\Product')
                                        <li>
                                            <a href="{{ route('admin.duplicate-joining') }}">ادغام محصولات</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\Price')
                                        <li>
                                            <a href="{{ route('admin.prices.index') }}">@lang('Products Prices')</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\CField')
                                        <li>
                                            <a href="{{ route('admin.c-fields.index') }}">اتریبیوت ها</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\Unit')
                                        <li>
                                            <a href="{{ route('admin.units.index') }}">واحدها در اتریبیوت ها</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.c-field-values.index') }}">مقادیر در اتریبیوت
                                                ها</a>
                                        </li>
                                        {{--c-field-values--}}
                                    @endcan
                                    @can('_list', 'App\Models\ProductVariableGroup')
                                        <li>
                                            <a href="{{ route('admin.product-variables.index') }}">متغیر ها در
                                                محصولات</a>
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        @endif

                        {{-- Bot Management --}}
                        @if ($user->can('_list', 'App\Bot') || $user->can('_list', 'App\SbBot') ||
                            $user->can('_list', 'App\SbProduct'))
                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                <h5 class="text-info"><i
                                            class="fa fa-android"></i> مدیریت ربات ها
                                </h5>
                                <ul>
                                    @can('_list', 'App\Models\Bot')
                                        <li>
                                            <a href="{{ route('admin.bots.index') }}">ربات های قیمت خوان</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\SbBot')
                                        <li>
                                            <a href="{{ route('admin.sb-bots.index') }}">ربات های سایت خوان</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\SbProduct')
                                        <li>
                                            <a href="{{ route('admin.sb-products.index') }}">کالاهای سایت ها</a>
                                        </li>
                                    @endcan
                                    {{-- @can('_list', 'App\Models\SbProduct') --}}
                                        <li>
                                            <a href="{{ route('admin.prompts.index') }}">پرامپت ها</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.crawl.resources.index') }}">منابع کراول</a>
                                        </li>
                                    {{-- @endcan --}}
                                </ul>
                            </div>
                        @endif


                        {{-- Seller Products Management
                            @if ($user->can('_list', 'App\Models\SellerProduct') || $user->can('_list', 'App\Models\SelectProduct')
                                || $user->can('_list', 'App\Models\PossibilityProduct') || $user->can('_list', 'App\Models\CreateProduct')
                                || $user->can('_list', 'App\Models\AssignmentProduct')
                                || $user->can('_list', 'App\Models\CompleteProduct'))
                                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                    <h5 class="text-primary"><i
                                                class="fa fa-list"></i> @lang('Creating Products')
                                    </h5>
                                    <ul>
                                        @can('_list', 'App\Models\SellerProduct')
                                            <li>
                                                <a href="{{ route('admin.sellers-products.index') }}">@lang('Sellers Products')</a>
                                            </li>
                                        @endcan
                                        @can('_list', 'App\Models\SelectProduct')
                                            <li>
                                                <a href="{{ route('admin.select-products.index') }}">@lang('Select Products')</a>
                                            </li>
                                        @endcan
                                        @can('_list', 'App\Models\PossibilityProduct')
                                            <li>
                                                <a href="{{ route('admin.possibility-products.index') }}">@lang('Product Possibility')</a>
                                            </li>
                                        @endcan
                                        @can('_list', 'App\Models\CreateProduct')
                                            <li>
                                                <a href="{{ route('admin.create-products.index') }}">@lang('Product First Creating')</a>
                                            </li>
                                        @endcan
                                        @can('_list', 'App\Models\AssignmentProduct')
                                            <li>
                                                <a href="{{ route('admin.assignment-products.index') }}">@lang('Product Assignment')</a>
                                            </li>
                                        @endcan
                                        @can('_list', 'App\Models\CompleteProduct')
                                            <li>
                                                <a href="{{ route('admin.complete-products.index') }}">@lang('Product Completing')</a>
                                            </li>
                                        @endcan
                                    </ul>
                                </div>
                            @endif
                            --}}
                        {{-- comment management --}}
                        @if ($user->can('_list', 'App\Models\Comment') || $user->can('_list', 'App\Models\Message') ||
                            $user->can('_list', 'App\Models\UserReport') || $user->can('_list', 'App\Models\ContactFaq') ||
                            $user->can('_list', 'App\Models\SiteFaq'))
                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                <h5 class="text-danger"><i
                                            class="fa fa-wechat"></i> @lang('Message Management')
                                </h5>
                                <ul>
                                    @can('_list', 'App\Models\Comment')
                                        <li>
                                            <a href="{{ route('admin.comments.index') }}">@lang('Comments')</a>
                                            @if ($comments_count)
                                                <span class="badge badge-pill badge-primary ml-1">{{ $comments_count }}</span>
                                            @endif
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\Message')
                                        <li>
                                            <a href="{{ route('admin.messages.index') }}">@lang('Messages')</a>
                                            @if ($messages_count)
                                                <span class="badge badge-pill badge-primary ml-1">{{ $messages_count }}</span>
                                            @endif
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\UserReport')
                                        <li>
                                            <a href="{{ route('admin.user-reports.index') }}">تخلفات گزارش شده</a>
                                            @if ($user_reports_count)
                                                <span class="badge badge-pill badge-primary ml-1">{{ $user_reports_count }}</span>
                                            @endif
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\ContactFaq')
                                        <li>
                                            <a href="{{ route('admin.contact-faqs.index') }}">@lang('Contact Faqs')</a>
                                            @if ($contact_faqs_Count)
                                                <span class="badge badge-pill badge-primary ml-1">{{ $contact_faqs_Count }}</span>
                                            @endif
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\SiteFaq')
                                        <li>
                                            <a href="{{ route('admin.site-faqs.index') }}">@lang('Site Faqs')</a>
                                            @if ($site_faqs_count)
                                                <span class="badge badge-pill badge-primary ml-1">{{ $site_faqs_count }}</span>
                                            @endif
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        @endif

                        @if ($user->can('_list', 'App\Models\Ticket') || $user->can('_list', 'App\Models\TicketingGroup'))
                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                <h5 class="text-info"><i class="fa fa-wechat"></i>
                                    پشتیبانی
                                </h5>
                                <ul>
                                    @can('_list', 'App\Models\TicketingGroup')
                                        <li>
                                            <a href="{{ route('admin.ticketing-groups.index') }}">گروه های پشتیبانی</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\Ticket')
                                        <li>
                                            <a href="{{ route('admin.ticket.index') }}">تیکت های جدید</a>
                                            @if ($tickets_count)
                                                <span class="badge badge-pill badge-primary ml-1">{{$tickets_count}}</span>
                                            @endif
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        @endif

                        @if ($user->can('_list', 'App\Models\Order')
|| $user->can('_list', 'App\Models\SellerService')
|| $user->can('_list', 'App\Models\SellerBankService')
|| $user->can('_list', 'App\Models\Invoice')
|| $user->can('_list', 'App\Models\SellerPayment')
|| $user->can('_list', 'App\Models\DiscountCode'))
                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                <h5 class="text-info"><i
                                            class="fa fa-money"></i> @lang('Financial Management')
                                </h5>
                                <ul>
                                    @can('_list', 'App\Models\Order')
                                        <li>
                                            <a href="{{ route('admin.orders.index') }}">@lang('Orders') (old)</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\SellerBankService')
                                        <li>
                                            <a href="{{ route('admin.seller-bank-services.index') }}">@lang('Seller Bank Service')</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\SellerService')
                                        <li>
                                            <a href="{{ route('admin.seller-services.index') }}">@lang('Seller Service')</a>
                                        </li>
                                    @endcan

                                    @can('_list', 'App\Models\Invoice')
                                        <li>
                                            <a href="{{ route('admin.invoices.index') }}">@lang('Invoice') (new)</a>

                                            @if($invoices_count['approved'])
                                                <span class="badge badge-success">{{ $invoices_count['approved'] }}</span>
                                            @endif
                                            @if($invoices_count['pending'])
                                                <span class="badge badge-warning">{{ $invoices_count['pending'] }}</span>
                                            @endif
                                            @if($invoices_count['rejected'])
                                                <span class="badge badge-danger">{{ $invoices_count['rejected'] }}</span>
                                            @endif
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\SellerPayment')
                                        <li>
                                            <a href="{{ route('admin.seller-payments.index') }}">
                                                @lang('Seller Payments')

                                            </a>
                                            @if($payments_count)
                                                <span class="badge badge-success">{{ $payments_count }}</span>
                                            @endif
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\DiscountCode')
                                        <li>
                                            <a href="{{ route('admin.discount-codes.index') }}">@lang('Discount Code')</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.discount-code-logs.index') }}">@lang('Discount Code Log')</a>
                                        </li>
                                    @endcan
                                    {{--
                                    @can('_list', 'App\Models\MembershipService')
                                        <li>
                                            <a href="{{ route('admin.membership-services.index') }}">@lang('Membership Services')</a>
                                        </li>
                                    @endcan
                                    --}}
                                    {{--
                                    @can('_list', 'App\Models\BannerService')
                                        <li>
                                            <a href="{{ route('admin.banner-services.index') }}">@lang('Banner Services')</a>
                                        </li>
                                    @endcan
                                    --}}
                                </ul>
                            </div>
                        @endif

                        @if ($user->can('_list', 'App\Models\Link') || $user->can('_list', 'App\Models\LinkCategory'))
                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                <h5 class="text-primary"><i
                                            class="fa fa-link"></i> @lang('Links Management')</h5>
                                <ul>
                                    @can('_list', 'App\Models\Link')
                                        <li>
                                            <a href="{{ route('admin.links.index') }}">@lang('Links')</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\LinkCategory')
                                        <li>
                                            <a href="{{ route('admin.link-categories.index') }}">@lang('Link Categories')</a>
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        @endif



                        @if ($user->can('_list', 'App\Models\File') || $user->can('_list', 'App\Models\Membership') ||
                            $user->can('_list', 'App\Models\Banner') || $user->can('_list', 'App\Models\Bank') ||
                            $user->can('_list', 'App\Models\State') || $user->can('_list', 'App\Models\City') ||
                            $user->can('_list', 'App\Models\Setting'))
                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                <h5 class="text-info"><i
                                            class="fa fa-cogs"></i> @lang('Basic Information')</h5>
                                <ul>
                                    @can('_list', 'App\Models\Setting')
                                        <li>
                                            <a href="{{ route('admin.settings.index') }}">@lang('Settings')</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.settings.phpinfo') }}"
                                               target="_blank">@lang('phpinfo')</a>
                                        </li>

                                    @endcan
                                    @can('_list','App\Models\TopBanner')
                                        <li>
                                            <a href="{{ route('admin.top-banners.index') }}">بنر بالای صفحه</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\File')
                                        <li>
                                            <a href="{{ route('admin.files.index') }}">@lang('Media Manager')</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\Membership')
                                        <li>
                                            <a href="{{ route('admin.memberships.index') }}">@lang('Memberships Prices')</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\Banner')
                                        <li>
                                            <a href="{{ route('admin.banners.index') }}">@lang('Banners Prices')</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\Bank')
                                        <li>
                                            <a href="{{ route('admin.banks.index') }}">@lang('Banks')</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\State')
                                        <li>
                                            <a href="{{ route('admin.states.index') }}">@lang('States')</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\City')
                                        <li>
                                            <a href="{{ route('admin.cities.index') }}">@lang('Cities')</a>
                                        </li>
                                    @endcan
                                    <li>
                                        <a href="{{ route('admin.read.index') }}">بروزرسانی محصولات از منابع دیگر</a>
                                    </li>
                                </ul>
                            </div>
                        @endif

                        @if (
                            $user->can('tech-workers', 'App\Models\Report') ||
                            $user->can('sale-workers', 'App\Models\Report') ||
                            $user->can('sales-chart', 'App\Models\Report') ||
                            $user->can('_list', 'App\Models\ReportSetting')
                        )
                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                <h5 class="text-success"><i class="it it-specificities"></i> گزارشات</h5>
                                <ul>
                                    @can('_list', 'App\Models\ReportSetting')
                                        <li>
                                            <a href="{{ route('admin.report-settings.index') }}">تنظیمات</a>
                                        </li>
                                    @endcan
                                    @can('tech-workers', 'App\Models\Report')
                                        <li>
                                            <a href="{{ route('admin.reports.tech-workers') }}">کارشناسان فنی</a>
                                        </li>
                                    @endcan
                                    @can('tech-workers-chart', 'App\Models\Report')
                                        <li>
                                            <a href="{{ route('admin.reports.tech-workers-chart') }}">عملکرد کارشناسان
                                                فنی</a>
                                        </li>
                                    @endcan
                                    @can('onlyown', 'App\Models\Report')
                                        <li>
                                            <a href="{{ route('admin.reports.tech-workers-my-chart') }}">عملکرد فنی
                                                من</a>
                                        </li>
                                    @endcan
                                    @can('sale-workers', 'App\Models\Report')
                                        <li>
                                            <a href="{{ route('admin.reports.sale-workers') }}">کارشناسان فروش</a>
                                        </li>
                                    @endcan
                                    @can('sales-chart', 'App\Models\Report')
                                        <li>
                                            <a href="{{ route('admin.reports.sales-chart') }}">عملکرد فروش</a>
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        @endif

                        @if ($user->can('_list', 'App\Models\SmsLog'))
                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                <h5 class="text-dark"><i class="it it-specificities"></i> لاگ ها</h5>
                                <ul>
                                    @can('_list', 'App\Models\SmsLog')
                                        <li>
                                            <a href="{{ route('admin.sms-logs.index') }}">پیامک</a>
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        @endif

                        @if ($user->can('view', 'App\Models\Metas') ||
                            $user->can('view', 'App\Models\FindReplace') ||
                            $user->can('view', 'App\Models\KeywordResearch'))
                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                <h5 class="text-success"><i class="it it-bot-icon-75"></i> آزمایشگاه</h5>
                                <ul>
                                    @can('view', 'App\Models\Metas')
                                        <li>
                                            <a href="{{ route('admin.laboratory.metas.index') }}">اصلاح متاها</a>
                                        </li>
                                    @endcan
                                    @can('view', 'App\Models\FindReplace')
                                        <li>
                                            <a href="{{ route('admin.laboratory.find-replace.index') }}">جایگزینی یک
                                                عبارت</a>
                                        </li>
                                    @endcan
                                    @can('view', 'App\Models\KeywordResearch')
                                        <li>
                                            <a href="{{ route('admin.laboratory.keyword-research.index') }}">کیورد
                                                ریسرچ</a>
                                        </li>
                                    @endcan
                                    @can('view', 'App\Models\Digikala')
                                        <li>
                                            <a href="{{ route('admin.read.index') }}">بروز رسانی از دیجی کالا</a>
                                        </li>
                                    @endcan
                                    @can('_list', 'App\Models\Accessibility')
                                        <li>
                                            <a href="{{ route('admin.laboratory.accessibility.index') }}">تست دسترسی
                                                ها</a>
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
