<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <base href="{{ URL::to('/') }}/">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    <link rel="shortcut icon" href="{{ asset('images/itbazar-favicons/favicon-16x16-v1.png') }}"/>
    {{\Illuminate\Support\Facades\Vite::useBuildDirectory('.')->withEntryPoints([
            'js/app.js',
            'sass/front.scss',
            'sass/site.scss',
            'css/main-fonts.css',
            'css/main.css',
            'css/error-page.css'
        ])->useManifestFilename('dist/manifest.json')
    }}
</head>
<body dir="rtl" style="background: #ffffff">
<div id="app">

    @include('html.header-new')

    {{--
    <div class="container-fluid">
        <div class="row">
            <div class="d-xl-block d-lg-block col-xl-3 col-lg-3 d-none">

            </div>
            <div class="d-xl-block d-lg-block col-xl-6 col-lg-6 d-none">
                <div id="slogan">
                    <div class="slogan">
                        <div class="module-body"><p style="margin: 0px;">مرجع قیمت روز کالاهای دیجیتال و معرفی منابع فروش بازار آی
                                تی ایران</p></div>
                    </div>
                </div>
            </div>
            <div class="d-xl-block d-lg-block col-xl-3 col-lg-3 d-none">
                <div id="logo">
                    <div class="logo">
                        <div class="module-body"><p style="margin: 0px;"><a href="https://www.itbazar.com/"><img title="آی تی بازار"
                                                                                                                 src="https://www.itbazar.com/images/logo.png"
                                                                                                                 alt="آی تی بازار"
                                                                                                                 width="200"
                                                                                                                 height="62"></a>
                            </p></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div id="main-menu" class="shadow">
                    <div>
                        <div class="module-body">
                            <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
                                <button type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                                        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"
                                        class="navbar-toggler"><span class="navbar-toggler-icon"></span></button>
                                <div class="d-xl-none d-lg-none"><a href="https://www.itbazar.com/login"
                                                                    class="btn text-white"><i class="fa fa-user-circle"></i><span> مدیر سایت </span></a>
                                </div>
                                <div id="navbarSupportedContent" class="collapse navbar-collapse">
                                    <ul class="navbar-nav">
                                        <li class="nav-item"><a href="https://www.itbazar.com" class="nav-link">آی تی
                                                بازار</a></li>
                                        <li class="nav-item"><a href="https://www.itbazar.com/_16.aspx" class="nav-link">مراکز
                                                فروش ( 5809 )</a></li>
                                        <li class="nav-item"><a href="https://www.itbazar.com/_17.aspx" class="nav-link">گارانتی
                                                های معتبر</a></li>
                                        <li class="nav-item"><a href="https://www.itbazar.com/mag"
                                                                class="nav-link">اخبار</a></li>
                                        <li class="nav-item"><a href="https://www.itbazar.com/_22.aspx" class="nav-link">افزایش
                                                فروش</a></li>

                                    </ul>
                                    <form action="https://www.itbazar.com/search_result.aspx" method="get"
                                          class="form-inline my-2 my-lg-0 d-xl-block d-lg-block d-none mr-auto navbar-search-form">
                                        <input name="q" type="text" placeholder="دنبال چه می گردید؟" aria-label="Search"
                                               class="form-control mr-sm-2">
                                        <button type="submit" aria-label="Search" class="btn btn-info my-2 my-sm-0">جستجو</button>
                                        <a href="https://www.itbazar.com" id="small-logo"
                                           class="d-xl-block d-lg-block d-none"><img title="آی تی بازار"
                                                                                     src="https://www.itbazar.com/images/itbazar-logo-white.png"
                                                                                     alt="آی تی بازار" width="152" height="42"></a>
                                    </form>
                                </div>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    --}}
    @if(isset($exception) && $exception->getStatusCode() == 404)
        @yield('content')
    @else
        <div class="container mt-5 mb-5">
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mt-5 mb-5">
                    <div id="content" style="padding: 16px; background: #f5f5f5; border: 1px solid #eeeeee; border-radius: 10px">
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    @endif
    @include('html.footer-new')

    {{--
    <footer class="container-fluid">
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div id="social">
                    <div>
                        <div class="module-body">
                            <ul class="socials">
                                <li><a href="https://t.me/joinchat/Byu-8D1Z2YP8Rmw649hk6g" target="_blank"
                                       rel="nofollow noopener"><em class="icon-telegram">تلگرام آی تی بازار</em></a></li>
                                <li><a href="https://www.instagram.com/itbazar_com/" target="_blank" rel="nofollow noopener"><em
                                                class="icon-instagram">اینستاگرام آی تی بازار</em></a></li>
                                <li><a href="https://plus.google.com/+Itbazarsite" target="_blank" rel="nofollow noopener"><em
                                                class="icon-plus">گوگل پلاس آی تی بازار</em></a></li>
                                <li><a href="https://ir.linkedin.com/in/itbazar" target="_blank" rel="nofollow noopener"><em
                                                class="icon-linkedin">لینکداین آی تی بازار</em></a></li>
                                <li><a href="https://www.aparat.com/itbazar" target="_blank" rel="nofollow noopener"><em
                                                class="icon-aparat">کانال آپارات آی تی بازار</em></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div id="footer">
                    <div class="row">
                        <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 col-12">
                            <div><h3 class="module-title"> آی تی بازار چگونه کار می کند؟ </h3>
                                <div class="module-body"><p class="text-justify">در حال حاضر سایت <a
                                                href="https://www.itbazar.com/">itbazar.com</a> تنها سایت 100% اختصاصی در زمینه IT
                                        به زبان فارسی میباشد که از سال 89 تا کنون به ارائه خدمات در خصوص معرفی منابع و فعالان بخش IT
                                        و کالاهای دیجیتال به مصرف کنندگان نهایی با امکان مقایسه قیمت بین صدها فروشنده ...</p></div>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 col-12">
                            <div class="links"><h3 class="module-title"><a href="https://www.itbazar.com/sc_10.aspx">بازار
                                        موبایل</a></h3>
                                <div class="module-body">
                                    <div class="container">
                                        <div class="row">
                                            <ul class="col-sm-12">
                                                <li><a href="https://www.itbazar.com/sc_10_6.aspx">گوشی موبایل آیفون</a>
                                                </li>
                                                <li><a href="https://www.itbazar.com/sc_10_3.aspx">گوشی موبایل سامسونگ</a>
                                                </li>
                                                <li><a href="https://www.itbazar.com/sc_10_73.aspx">گوشی موبایل هواوی</a>
                                                </li>
                                                <li><a href="https://www.itbazar.com/sc_10_9.aspx">گوشی موبایل ال جی</a>
                                                </li>
                                                <li><a href="https://www.itbazar.com/sc_10_703.aspx">گوشی موبایل
                                                        شیائومی</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 col-12">
                            <div class="links"><h3 class="module-title"><a href="https://www.itbazar.com/sc_46.aspx">قیمت لپ تاپ</a>
                                </h3>
                                <div class="module-body">
                                    <div class="container">
                                        <div class="row">
                                            <ul class="col-sm-12">
                                                <li><a href="https://www.itbazar.com/sc_46_1.aspx">لپ تاپ ایسوس</a></li>
                                                <li><a href="https://www.itbazar.com/sc_46_86.aspx">لپ تاپ لنوو</a></li>
                                                <li><a href="https://www.itbazar.com/sc_46_4.aspx">لپ تاپ اچ پی</a></li>
                                                <li><a href="https://www.itbazar.com/sc_46_6.aspx">لپ تاپ اپل</a></li>
                                                <li><a href="https://www.itbazar.com/sc_46_2.aspx">لپ تاپ ایسر</a></li>
                                                <li><a href="https://www.itbazar.com/sc_46_7.aspx">لپ تاپ دل</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 col-12">
                            <div class="links"><h3 class="module-title"><a href="https://www.itbazar.com/sc_29.aspx">ماشین اداری</a>
                                </h3>
                                <div class="module-body">
                                    <div class="container">
                                        <div class="row">
                                            <ul class="col-sm-12">
                                                <li><a href="https://www.itbazar.com/sc_38.aspx">پرینتر</a></li>
                                                <li><a href="https://www.itbazar.com/sc_43.aspx">کارتریج</a></li>
                                                <li><a href="https://www.itbazar.com/sc_40.aspx">دستگاه فتوکپی</a></li>
                                                <li><a href="https://www.itbazar.com/sc_86.aspx">ویدئو پروژکتور</a></li>
                                                <li><a href="https://www.itbazar.com/sc_42.aspx">بارکدخوان</a></li>
                                                <li><a href="https://www.itbazar.com/sc_143.aspx">جی پی اس</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 col-12">
                            <div class="links"><h3 class="module-title"><a href="https://www.itbazar.com/sc_50.aspx">قیمت سرور</a>
                                </h3>
                                <div class="module-body">
                                    <div class="container">
                                        <div class="row">
                                            <ul class="col-sm-12">
                                                <li><a href="https://www.itbazar.com/sc_50_4.aspx">سرور اچ پی</a></li>
                                                <li><a href="https://www.itbazar.com/sc_50_191.aspx">سرور سوپرمایکرو</a>
                                                </li>
                                                <li><a href="https://www.itbazar.com/sc_50_7.aspx">سرور دل</a></li>
                                                <li><a href="https://www.itbazar.com/sc_50_1.aspx">سرور ایسوس</a></li>
                                                <li><a href="https://www.itbazar.com/sc_50_164.aspx">مادربرد سرور</a></li>
                                                <li><a href="https://www.itbazar.com/sc_50_162.aspx">هارد سرور</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-6 col-sm-12 col-12">
                            <div class="links"><h3 class="module-title"><a href="https://www.itbazar.com/sc_30.aspx">تجهیزات
                                        شبکه</a></h3>
                                <div class="module-body">
                                    <div class="container">
                                        <div class="row">
                                            <ul class="col-sm-12">
                                                <li><a href="https://www.itbazar.com/sc_129_152.aspx">سوئیچ سیسکو</a></li>
                                                <li><a href="https://www.itbazar.com/sc_51_128.aspx">روتر میکروتیک</a>
                                                </li>
                                                <li><a href="https://www.itbazar.com/sc_51_66.aspx">مودم دی لینک</a></li>
                                                <li><a href="https://www.itbazar.com/sc_51_16.aspx">مودم تی پی لینک</a>
                                                </li>
                                                <li><a href="https://www.itbazar.com/sc_136.aspx">کابل شبکه</a></li>
                                                <li><a href="https://www.itbazar.com/sc_138.aspx">تجهیزات پسیو</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div id="copyright">
                    <div class="copyright">
                        <div class="module-body"><p>تمامی حقوق سايت آی تی بازار، نزد موسسه سروش ارتباطات سورنا محفوظ است. کپی برداری به هر
                                نحو از محتوای سايت طبق شرع و قانون مجاز نمی باشد و بر اساس ماده 12 قانون جرايم رايانه ای پيگرد
                                قانونی دارد.</p>
                            <p>طراحی سایت توسط تیم توسعه آی تی بازار</p>
                            <p class="en">Copyright 2005-2019</p></div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    --}}
    @if(isset($exception) && $exception->getStatusCode() == 404)
{{--        <script src="{{ asset('js/app.js') . '?' . \App\Models\Setting::get('version') }}"></script>--}}
{{--        @vite--}}
    @endif
</div>
</body>
</html>
