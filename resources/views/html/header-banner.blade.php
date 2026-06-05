{{--@if (\App\Models\Setting::get('topbanner.active', 0))--}}
{{--    <div id="top-banner" class="text-center" style="background: {{ \App\Models\Setting::get('topbanner.background', '#ffffff') }};">--}}
{{--        <div class="container">--}}
{{--            <a href="{{ \App\Models\Setting::get('topbanner.link', 'https://www.instagram.com/itbazar_com/') }}" target="_blank" rel="nofollow noopener">--}}
{{--                <picture>--}}
{{--                    --}}{{----}}
{{--                    <source srcset="{{ asset(\App\Models\Setting::get('topbanner.desktop.webp', 'images/top-banners/banner-desktop.webp')) }}" type="image/webp"--}}
{{--                            media="(min-width: 768px)">--}}
{{--                    <source srcset="{{ asset(\App\Models\Setting::get('topbanner.mobile.webp', 'images/top-banners/banner-mobile.webp')) }}" type="image/webp"--}}
{{--                            media="(max-width: 767px)">--}}

{{--                    <source srcset="{{ asset(\App\Models\Setting::get('topbanner.desktop.jpg', 'images/top-banners/banner-desktop.jpg')) }}" type="image/jpg"--}}
{{--                            media="(min-width: 768px)">--}}
{{--                    <source srcset="{{ asset(\App\Models\Setting::get('topbanner.mobile.jpg', 'images/top-banners/banner-mobile.jpg')) }}" type="image/jpg"--}}
{{--                            media="(max-width: 767px)">--}}

{{--                    <img src="{{ asset(\App\Models\Setting::get('topbanner.desktop.jpg', 'images/top-banners/banner-desktop.jpg')) }}"--}}
{{--                         alt="{{ \App\Models\Setting::get('topbanner.alt', 'آی تی بازار') }}"--}}
{{--                         title="{{ \App\Models\Setting::get('topbanner.title', 'آی تی بازار') }}" width="100%" height="auto"/>--}}
{{--                </picture>--}}
{{--            </a>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--@endif--}}
@php($topBanner = \App\Models\TopBanner::whereStatus('p')->latest()->first())
@if($topBanner)
    <div id="top-banner" class="text-center" style="background: {{ $topBanner->back_color ? $topBanner->back_color : '#ffffff' }};">
        <div class="container">
            <a href="{{ $topBanner->link ? $topBanner->link : 'https://www.instagram.com/itbazar_com/' }}" target="_blank" rel="nofollow noopener">
                <picture>
                    <source srcset="{{ 'storage/top-banners/'.$topBanner->id.'/'.$topBanner->desktop_webp_url }}" type="image/webp"
                            media="(min-width: 768px)">
                    <source srcset="{{ 'storage/top-banners/'.$topBanner->id.'/'.$topBanner->mobile_webp_url }}" type="image/webp"
                            media="(max-width: 767px)">

                    <source srcset="{{ 'storage/top-banners/'.$topBanner->id.'/'.$topBanner->desktop_jpg_url }}" type="image/jpg"
                            media="(min-width: 768px)">
                    <source srcset="{{ 'storage/top-banners/'.$topBanner->id.'/'.$topBanner->mobile_jpg_url }}" type="image/jpg"
                            media="(max-width: 767px)">

                    <img src="{{ 'storage/top-banners/'.$topBanner->id.'/'.$topBanner->desktop_jpg_url }}"
                         alt="{{ $topBanner->alt ? $topBanner->alt : 'آی تی بازار' }}"
                         title="{{ $topBanner->title ? $topBanner->title : 'آی تی بازار' }}" width="100%" height="auto"/>
                </picture>
            </a>
        </div>
    </div>
@endif
