<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <!-- Global site tag (gtag.js) - Google Analytics -->

        <script async src="https://www.googletagmanager.com/gtag/js?id=UA-33587367-3"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }

            gtag('js', new Date());
            gtag('config', 'UA-33587367-3');
        </script>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <base href="{{ URL::to('/') }}/">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($page) ? $page->page_title : '' }}</title>
    <meta name="keywords" content="{{ isset($page) ? $page->meta_keywords : '' }}"/>
    <meta name="description" content="{{ isset($page) ? $page->meta_description : '' }}"/>
    <meta name="referrer" content="always"/>
    <meta name="theme-color" content="#a70303"/>

    @if (isset($page) && $page->route_name === 'site.product.prices')
        <meta name="robots" content="noindex, follow" />
    @endif

    @if (isset($page) && $page->route_name === 'site.product')
        <meta name="robots" content="index, follow" />
    @endif

    @if (isset($canonical))
        <link rel="canonical" href="{{ $canonical }}"/>
    @endif

    {{--
    @if (isset($amp))
        <link rel="amphtml" href="{{ $amp }}">
    @endif
    --}}

    <link rel="shortcut icon" href="{{ asset('images/itbazar-favicons/favicon-16x16.png') }}"/>
    <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('images/itbazar-favicons/apple-icon-57x57.png') }}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('images/itbazar-favicons/apple-icon-60x60.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('images/itbazar-favicons/apple-icon-72x72.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('images/itbazar-favicons/apple-icon-76x76.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('images/itbazar-favicons/apple-icon-114x114.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('images/itbazar-favicons/apple-icon-120x120.png') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('images/itbazar-favicons/apple-icon-144x144.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('images/itbazar-favicons/apple-icon-152x152.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/itbazar-favicons/apple-icon-180x180.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/itbazar-favicons/android-icon-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/itbazar-favicons/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/itbazar-favicons/favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/itbazar-favicons/favicon-16x16.png') }}">
    <meta name="msapplication-TileImage" content="{{ asset('images/itbazar-favicons/ms-icon-144x144.png') }}">

{{--    <link href="{{ asset('css/app.css') . '?' . \App\Models\Setting::get('version') }}" rel="stylesheet">--}}
    {{--<link href="{{ asset('css/rtl.css') . '?' . \App\Models\Setting::get('version') }}" rel="stylesheet">--}}
{{--    <link href="{{ asset('css/fonts.css') . '?' . \App\Models\Setting::get('version') }}" rel="stylesheet">--}}
{{--    <link href="{{ asset('css/front.css') . '?' . \App\Models\Setting::get('version') }}" rel="stylesheet">--}}


        <link rel='dns-prefetch' href='//googletagmanager.com'/>

    {{--
    <link rel='dns-prefetch' href='//cdn.sendpulse.com'/>
    --}}

        <link rel='preconnect' href='//certify.alexametrics.com'/>
        <link rel='preconnect' href='//certify-js.alexametrics.com'/>
        <link rel='preconnect' href='//stats.g.doubleclick.net'/>
        <link rel='preconnect' href='//www.google-analytics.com'/>
        <link rel='preconnect' href='//www.google.com'/>
        <link rel='preconnect' href='//www.gstatic.com'/>
        <link rel='preconnect' href='//fonts.gstatic.com'/>


    <link rel="preload" href="/dist/fonts/fontawesome-webfont.woff2" as="font" type="font/woff2"
          crossorigin/>
    <link rel="preload" href="/dist/fonts/woff2/IRANSansWeb_Bold.woff2" as="font" type="font/woff2"
          crossorigin/>
    <!-- Start Alexa Certify Javascript -->

    <script type="text/javascript">
        _atrk_opts = {atrk_acct: "ZYrok1acFH008/", domain: "itbazar.com", dynamic: true};
        (function () {
            var as = document.createElement('script');
            as.type = 'text/javascript';
            as.async = true;
            as.src = "https://certify-js.alexametrics.com/atrk.js";
            var s = document.getElementsByTagName('script')[0];
            s.parentNode.insertBefore(as, s);
        })();
    </script>
    <noscript><img src="https://certify.alexametrics.com/atrk.gif?account=ZYrok1acFH008/"
                   style="display:none"
                   height="1" width="1" alt=""/></noscript>

    <!-- End Alexa Certify Javascript -->
    {{--
    <script charset="UTF-8" src="//cdn.sendpulse.com/js/push/c0e1cb09b6f1fdccaeb7b3088d3e2620_1.js"
            async></script>
    --}}
</head>
<body dir="rtl">
<div id="app">
    @php
        // Init $hasPosX
        for ($i = 1; $i <= 31; $i++) {
            $varname =  'hasPos' . $i;
            ${$varname} = false;
        }

        if (isset($modules)) {
            $i = 0;
            foreach ($modules as $poslabel => $posvalue) {
                $i++;
                $varname =  'hasPos' . $i;
                ${$varname} = $posvalue->count() > 0;
            }
        }

        $includePos = function ($module) {
            return 'layouts.modules.' . ($module->widget ? $module->widget->widgettype->name : 'banner');
        }
    @endphp

    @include('html.header')

    <div class="container-fluid">
        <div class="row">

            @if ($hasPos6)
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div id="breadcrumb">
                        @foreach ($modules['position-6'] as $module)
                            @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($hasPos7 || $hasPos8)
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="row">
                        <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12 mb-4">
                            @if ($hasPos7)
                                <div class="box" id="beside-slideshow">
                                    @foreach ($modules['position-7'] as $module)
                                        @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="col-xl-9 col-lg-9 col-md-12 col-sm-12 col-12 mb-4">
                            @if ($hasPos8)
                                <div class="box" id="slideshow">
                                    @foreach ($modules['position-8'] as $module)
                                        @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            @if ($hasPos9 || $hasPos10 || $hasPos11)
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="row">
                        <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12 mb-4">
                            @if ($hasPos9)
                                <div class="box" id="beside-special-suggestion-1">
                                    @foreach ($modules['position-9'] as $module)
                                        @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="col-xl-9 col-lg-9 col-md-12 col-sm-12 col-12">
                            @if ($hasPos10 || $hasPos11)
                                <div class="row">
                                    @if ($hasPos10)
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 text-center mb-4">
                                            <div class="box" id="banner-1">
                                                <div class="row">
                                                    @foreach ($modules['position-10'] as $module)
                                                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                                                            @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    @if ($hasPos11)
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-4">
                                            <div class="box" id="special-suggestion-1">
                                                @foreach ($modules['position-11'] as $module)
                                                    @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif


            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="row">
                    @php
                        $hasSidebar = $hasPos12 || $hasPos16 || $hasPos18;
                    @endphp

                    @if($hasSidebar)
                        <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12">
                            <aside id="sidebar">
                                @if ($hasPos12)
                                    <div class="box text-center mb-4" id="banner-2">
                                        @foreach ($modules['position-12'] as $module)
                                            @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                        @endforeach
                                    </div>
                                @endif

                                @if ($hasPos16)
                                    <div class="box mb-4 d-xl-block d-lg-block d-none" id="categories">
                                        @foreach ($modules['position-16'] as $module)
                                            @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                        @endforeach
                                    </div>
                                @endif

                                @if ($hasPos18)
                                    <div class="box text-center mb-4" id="banner-6">
                                        @foreach ($modules['position-18'] as $module)
                                            @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                        @endforeach
                                    </div>
                                @endif
                            </aside>
                        </div>
                    @endif

                    <div class="{{ $hasSidebar ? 'col-xl-9 col-lg-9 ' : 'col-xl-12 col-lg-12 ' }}col-md-12 col-sm-12 col-12 {{ isset($page) ? $page->css_class: '' }}">

                        <div class="row">

                            @if ($hasPos14)
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 text-center mb-4">
                                    <div class="box" id="banner-3">
                                        @foreach ($modules['position-14'] as $module)
                                            @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if ($hasPos15)
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 text-center mb-4">
                                    <div class="box" id="banner-4">
                                        <div class="row">
                                            @foreach ($modules['position-15'] as $module)
                                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                                                    @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if ($hasPos13)
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-4">
                                    <div class="box" id="special-suggestion-2">
                                        @foreach ($modules['position-13'] as $module)
                                            @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                        </div>

                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-4">
                                <div class="box1">
                                    <div class="row">
                                        @php
                                            $hasBesidecontent = $hasPos17;
                                        @endphp

                                        <div class="{{ $hasBesidecontent ? 'col-xl-10 col-lg-10 ' : 'col-xl-12 col-lg-12 ' }}col-md-12 col-sm-12 col-12">
                                            <div id="content">
                                                @yield('content')
                                            </div>
                                        </div>

                                        @if ($hasBesidecontent)
                                            <div class="col-xl-2 col-lg-2 col-md-12 col-sm-12 col-12 text-center">
                                                <div id="banner-5">
                                                    <div class="row">
                                                        @foreach ($modules['position-17'] as $module)
                                                            <div class="col-xl-12 col-lg-12 col-md-3 col-sm-6 col-6">
                                                                @include('layouts.modules.' . ($module->widget ? $module->widget->widgettype->name : 'banner'), ['module' => $module])
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if ($hasPos19)
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 text-center mb-4">
                                    <div class="box" id="banner-7">
                                        @foreach ($modules['position-19'] as $module)
                                            @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>

                </div>
            </div>


            @if ($hasPos20 || $hasPos22)
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-4">
                    <div class="box">
                        <div class="row">
                            <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                                <div id="sellers">
                                    @foreach ($modules['position-22'] as $module)
                                        @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 col-12">
                                <div id="news">
                                    @foreach ($modules['position-20'] as $module)
                                        @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if ($hasPos23)
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-4 text-center">
                    <div class="box" id="banner-9">
                        @foreach ($modules['position-23'] as $module)
                            @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($hasPos24)
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-4">
                    <div class="box" id="top-products">
                        @foreach ($modules['position-24'] as $module)
                            @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($hasPos25)
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-4">
                    <div class="box" id="new-products">
                        @foreach ($modules['position-25'] as $module)
                            @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($hasPos26 || $hasPos27)
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="row">
                        <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12 mb-4">
                            @if ($hasPos26)
                                <div class="box" id="certificates">
                                    @foreach ($modules['position-26'] as $module)
                                        @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="col-xl-9 col-lg-9 col-md-12 col-sm-12 col-12 mb-4">
                            @if ($hasPos27)
                                <div class="box" id="links">
                                    @foreach ($modules['position-27'] as $module)
                                        @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>

    @include('html.footer')

</div>

{{-- Basic scripts BEGIN --}}
{{--
<script src="{{ asset('js/manifest.js') . '?' . \App\Models\Setting::get('version') }}"></script>
<script src="{{ asset('js/vendor.js') . '?' . \App\Models\Setting::get('version') }}"></script>
--}}
{{--<script src="{{ asset('js/app.js') . '?' . \App\Models\Setting::get('version') }}"></script>--}}
{{--@vite--}}
{{-- Basic scripts END --}}

{{-- Invisible captcha script BEGIN --}}
@if (\App\Models\Setting::get('recaptcha.status') == 1 && isset($captcha_form_id))
    <script src="https://www.google.com/recaptcha/api.js?hl=fa" defer></script>
    <script>
        function onSubmit{{ $captcha_form_id }} (token) {
            document.getElementById("{{ $captcha_form_id }}").submit();
        }
    </script>
@endif
{{-- Invisible captcha script END --}}

{{-- Structured data BEGIN --}}
@if (isset($page) && in_array($page->route_name , ['site.index', 'contact1', 'site.guaranty', 'site.seller', 'site.product', 'site.category.products']))
    @include('layouts.components.structured.' . $page->route_name)
@endif
@include('layouts.components.structured.breadcrumb')
{{-- Structured data END --}}

@if (Auth::user() && session('show_popup_messages') && Auth::user()->unreadAdminMessagesCount())
    <script>
        var count = '{{ Auth::user()->unreadAdminMessagesCount() }}';
        var role_id = '{{ Auth::user()->role_id }}';
        showPopupMessages(count, role_id);
    </script>
@endif
</body>
</html>

