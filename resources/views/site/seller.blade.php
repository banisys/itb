@extends('layouts.front')

@section('content')
    @component('layouts.components.breadcrumb', ['modules' => $modules])
    @endcomponent
    {{-- top banners - BT710 (A) --}}
    @if ($modules['position-14']->count())
            <div id="banners-position-14" class="mt-4 mb-4">
                <banner api-url="{{ route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners'])) }}"
                        position="position-14"></banner>
            </div>
    @endif
    {{-- top banners - BT710 (A) --}}
    <div  class="container box1">

        <div id="content">
    <h1 class="page-title">
        {{ $page->title }}
        @if (\Illuminate\Support\Facades\Auth::check())
            @if ($user->group === 'admin')
                <span class="btn btn-warning btn-sm">{{ $seller->id }}</span>

                @if ($user->can('_list', 'App\Crm'))
                    <button class="btn btn-success float-right" @click.prevent="viewStoreInCrm({{ $seller->id }})">
                        <i class="fa fa-leaf"></i>
                        CRM
                    </button>
                @endif
            @endif
        @endif
    </h1>

    @if (!\Illuminate\Support\Facades\Auth::check())
        <div class="alert alert-danger">
            برای مشاهده اطلاعات کامل فروشنده،
            <a href="{{ route('login') }}" rel="nofollow">به حساب کاربری خود وارد شوید.</a>
        </div>
    @endif

    @component('layouts.components.seller', ['seller' => $seller, 'show_avatar' => true])
    @endcomponent

    @if ($activeMembershipService)
        <p class="text-center mt-5">
            <a href="{{ route('site.seller.prices', [$seller->alias]) }}" class="btn btn-lg btn-info text-white"
               target="_blank">
                قیمت کالاهای
                {{ $seller->store_name }}
            </a>
        </p>
    @endif

    @if (count($last_products))
        <div id="last-products" class="part">
            <h2 class="part-title">بروزترین محصولات فروشگاه
                {{ $seller->store_name }}
            </h2>
            <my-carousel
                    with-caption
                    id="last-products-slider"
                    :images="{{ json_encode($last_products) }}">
            </my-carousel>
        </div>
    @endif

    {{-- TODO: Remove auth()->check() and 2
    @if(isset($sellerAds['ads']) && count($sellerAds['ads']) && auth()->check() && auth()->user()->id == 2)
        <div id="related-ads" class="tab-ads">
            <tab-ads :ads="{{ json_encode($sellerAds['ads']) }}"
                     :related-ads-count="{{ json_encode($sellerAds['sellerAdsCount']) }}"
                     :related-ads-link="{{ json_encode($sellerAds['sellerAdsLink']) }}"
                     :link-title="{{ isset($sellerAds['linkTitle']) ? json_encode($sellerAds['linkTitle']) : json_encode('') }}"
                     :title="{{ json_encode('آگهی های فروشگاه '.$seller->store_name) }}"></tab-ads>
        </div>
    @endif
    --}}

    @if($seller->lat > -1 && $seller->lon > -1)
        <my-map :lat="{{ $seller->lat }}" :lon="{{ $seller->lon }}" :zoom="15" :marker-draggable="false"></my-map>
    @endif

    @if ($user && $user->id !== $seller->user_id)
        <h2 class="part-title mt-3">
            ارتباط با فروشگاه
            {{ $seller->store_name }}
        </h2>
        <my-seller-message-form
                recaptcha-sitekey="{{ \App\Models\Setting::get('recaptcha.status', '0') == '1' ? \App\Models\Setting::get('recaptcha.sitekey') : '' }}"
                id="{{ $captcha_form_id }}"
                :seller="{{ json_encode($seller) }}"
                :user="{{ json_encode($user) }}">
        </my-seller-message-form>
    @else
        <h2 class="part-title mt-3">
            ارتباط با فروشگاه
            {{ $seller->store_name }}
        </h2>
        <div class="alert alert-info">برای ارسال پیام به فروشگاه وارد شده یا ثبت نام کنید!</div>
    @endif
        </div>
    </div>

@endsection
