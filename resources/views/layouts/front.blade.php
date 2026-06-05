<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('layouts.head')
</head>
<body dir="rtl"
      class="{{ isset($page) ? $page->css_class : '' }} {!! isset($customCss) ? implode(' ', $customCss) : '' !!}">
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5Z5PT5N"
                  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<div id="app">
    <otp-modal></otp-modal>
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


    {{-- header-banner --}}
    @include('html.header-banner')
    {{-- header-banner --}}


    @include('html.header-new')

    @if (isset($route) && (in_array($route->getName(), [
            // Site
            'site.index', 'site.product', 'site.guaranties', 'site.guaranty', 'site.category.prices',
            'site.category.brand.prices', 'site.test', 'site.category.products', 'site.category.brand.products',
            'site.terms-of-service', 'site.about', 'site.contact1', 'site.announce', 'site.terms',
            'site.contact', 'site.seo', 'site.deals', 'site.hire', 'site.careers.index', 'site.search','site.faqs',
            'site.black-friday', 'site.cyber-monday', 'site.itagahi', 'site.tariff',

            // User
            'user.verify',
            'user.password.edit',

            // Seller
            'seller.how-to-request-bot',
            'seller.how-to-update-price',
            'seller.how-to-update-price',
            'seller.documents.index',
            'seller.transactions',
            'seller.sb-products.index',
            'seller.password.edit',
        ])) || (isset($route_name) && (in_array($route_name, [
            'site.product', 'site.search','seller.index','site.sellers','site.city.sellers','site.state.sellers',
            'site.seller',
            'site.app',
            ]))))
        @yield('content')
    @else
        <div class="container-fluid">
        <div class="row">

            @if ($hasPos6)
                @component('layouts.components.breadcrumb', ['modules' => $modules])
                @endcomponent
            {{--
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div id="breadcrumb">
                        @foreach ($modules['position-6'] as $module)
                            @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                        @endforeach
                    </div>
                </div>--}}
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
                                            <div class="box pl-2 pr-2" id="banner-1">
                                                @component('layouts.components.banners', ['modules' => $modules, 'position' => 'position-10', 'old' => true])
                                                @endcomponent

                                                {{--
                                                @foreach ($modules['position-10'] as $module)
                                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                                                        @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                                    </div>
                                                @endforeach
                                                --}}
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
                <div class="row container">
                    @php
                        $hasSidebar = $hasPos12 || $hasPos16 || $hasPos18;
                    @endphp

                    @if($hasSidebar)
                        <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12">
                            <aside id="sidebar">
                                @if ($hasPos12)
                                    <div class="box text-center mb-4 pl-2 pr-2" id="banner-2">
                                        @component('layouts.components.banners',
                                            ['modules' => $modules, 'position' => 'position-12', 'old' => true, 'css_class' =>  'mb-2'])
                                        @endcomponent

                                        {{--
                                        @foreach ($modules['position-12'] as $module)
                                            @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                        @endforeach
                                        --}}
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
                                    <div class="box text-center mb-4 pl-2 pr-2" id="banner-6">
                                        @component('layouts.components.banners', ['modules' => $modules, 'position' => 'position-18', 'old' => true])
                                        @endcomponent

                                        {{--
                                        @foreach ($modules['position-18'] as $module)
                                            @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                        @endforeach
                                        --}}
                                    </div>
                                @endif
                            </aside>
                        </div>
                    @endif

                    <div class="{{ $hasSidebar ? 'col-xl-9 col-lg-9 ' : 'col-xl-12 col-lg-12 ' }}col-md-12 col-sm-12 col-12 {{ isset($page) ? $page->css_class: '' }}">

                        <div class="row">

                                @if ($hasPos14)
                                    {{-- banners --}}
                                    <div class="container  p-0  banners-container">
                                        <div id="banners-position-14">
                                            <banners v-if="$root.lazy2_loaded" :items="$root.banners"></banners>
                                        </div>
                                    </div>
                                    {{-- banners --}}
                                @endif

                            @if ($hasPos15)
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 text-center mb-4">
                                    <div class="box pl-2 pr-2" id="banner-4">
                                        @component('layouts.components.banners',
                                            ['modules' => $modules, 'position' => 'position-15', 'old' => true, 'css_class' => 'mb-2'])
                                        @endcomponent
                                        {{--
                                        @foreach ($modules['position-15'] as $module)
                                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                                                @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                            </div>
                                        @endforeach
                                        --}}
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
                                                <div id="banner-5" class="">
                                                    @component('layouts.components.banners', ['modules' => $modules, 'position' => 'position-17', 'old' => true])
                                                    @endcomponent
                                                    {{--
                                                    @foreach ($modules['position-17'] as $module)
                                                        <div class="col-xl-12 col-lg-12 col-md-3 col-sm-6 col-6">
                                                            @include('layouts.modules.' . ($module->widget ? $module->widget->widgettype->name : 'banner'), ['module' => $module])
                                                        </div>
                                                    @endforeach
                                                    --}}
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if ($hasPos19)
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 text-center mb-4">
                                    <div class="box pl-2 pr-2" id="banner-7">
                                        @component('layouts.components.banners', ['modules' => $modules, 'position' => 'position-19', 'old' => true])
                                        @endcomponent

                                        {{--
                                        @foreach ($modules['position-19'] as $module)
                                            @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                        @endforeach
                                        --}}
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
                    <div class="box pl-2 pr-2" id="banner-9">
                        @component('layouts.components.banners', ['modules' => $modules, 'position' => 'position-23', 'old' => true])
                        @endcomponent

                        {{--
                        @foreach ($modules['position-23'] as $module)
                            @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                        @endforeach
                        --}}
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
                        {{--
                        <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12 mb-4">
                            @if ($hasPos26)
                                <div class="box" id="certificates">
                                    @foreach ($modules['position-26'] as $module)
                                        @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        --}}
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-4">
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
    @endif

    @include('html.footer-new')

</div>

@include('layouts.last-scripts')


@php
    if (isset($start_time)) {
        $end_time = microtime(true);
        echo '<span style="display:none;">' . ($end_time - $start_time) . '</span>';
    }
@endphp

<!-- Google Tag Manager start -->
<script>
    (function (w, d, s, l, i) {
        w[l] = w[l] || [];
        w[l].push({
            'gtm.start': new Date().getTime(),
            event: 'gtm.js'
        });
        var f = d.getElementsByTagName(s)[0],
            j = d.createElement(s),
            dl = l != 'dataLayer' ? '&l=' + l : '';
        j.async = true;
        j.src =
            'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
        f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', 'GTM-5Z5PT5N');
</script>
<!-- End Google Tag Manager end -->

</body>
{{--
@if (isset($s))
    {{ $s }}
@endif
--}}
</html>

