@extends('layouts.front')

@section('content')
    <div class="{{ $is_desktop ? 'container' : 'container-fluid' }} app-page">
        {{-- appication --}}
        <div class="app-curve-red">
            <div class="app-curve-white">
                <div class="app-head">
                    <div class="row">
                        <div class="col-text col col-xx-6 col-el-6 col-xl-6 col-lg-12 col-sm-12 col-tm-12">
                            <h1 class="app-text-black">
                                اپلیکیشن
                                @if ($is_desktop)
                                    <logo style="display: inline-block" desktop/>
                                @else
                                    <span>آی تی بازار</span>
                                @endif
                            </h1>
                            <div class="text-justify app-content">
                                آی تی بازار، از سال 1389 به عنوان اولین سایت %100 تخصصی در زمینه اعلام قیمت روز کالاهای دیجیتال
                                در ایران شروع به فعالیت کرد.
                                امروزه بیش از 6000 شرکت و فروشگاه اینترنتی در بیش از 330 شهر
                                در سراسر ایران شامل تولیدکنندگان داخلی، واردکنندگان اصلی و نمایندگی های فروش برتر
                                در این بازار تخصصی حضور دارند و قیمت کالاهایشان را به صورت لحظه ای به روزرسانی می کنند.
                            </div>
                        </div>
                        <div class="col-image col col-xx-6 col-el-6 col-xl-6 col-lg-12 col-sm-12 col-tm-12">
                            <picture>
                                <source srcset="{{ asset('images/app/app-main.webp') }}, {{ asset('images/app/app-main.webp') }} 2x" type="image/webp"/>
                                <source srcset="{{ asset('images/app/app-main.png') }}, {{ asset('images/app/app-main.png') }} 2x" type="image/png"/>
                                <img src="{{ asset('images/app/app-main.png') }}"
                                     srcset=""
                                     title="آی تی تخفیف" alt="آی تی تخفیف"
                                     width="389" height="719"
                                     class="app-image"/>
                            </picture>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- feature --}}
        <div class="mt-5 app-feature">
            <h2 class="app-text-red">ویژگی های اپلیکیشن {{ $is_desktop ? 'آی تی بازار' : '' }}</h2>
            <div class="row">
                <div class="app-col">
                    <div class="row no-gutters text-center">
                        <div class="col-lg-12 col-md-4 col-sm-4 col-tm-6">
                            <picture>
                                <source srcset="{{ asset('images/app/app-ittakhfif.webp') }}, {{ asset('images/app/app-ittakhfif.webp') }} 2x" type="image/webp"/>
                                <source srcset="{{ asset('images/app/app-ittakhfif.png') }}, {{ asset('images/app/app-ittakhfif.png') }} 2x" type="image/png"/>
                                <img src="{{ asset('images/app/app-ittakhfif.png') }}"
                                     srcset=""
                                     title="آی تی تخفیف" alt="آی تی تخفیف"
                                     width="100%" height="auto"
                                     class="app-image"/>
                            </picture>
                        </div>
                        <div class="col-lg-12 col-md-8 col-sm-8 col-tm-6">
                            <div class="p-1 app-card shadow-sm">
                                <h3 class="app-text-red mt-3 mb-4">آی تی تخفیف</h3>
                                تخفیف های جذاب فروشگاه های آی تی کشور
                            </div>
                        </div>
                    </div>
                </div>
                <div class="app-col">
                    <div class="row no-gutters text-center app-reverse">
                        <div class="col-lg-12 col-md-4 col-sm-4 col-tm-6">
                            <picture>
                                <source srcset="{{ asset('images/app/app-categories.webp') }}, {{ asset('images/app/app-categories.webp') }} 2x" type="image/webp"/>
                                <source srcset="{{ asset('images/app/app-categories.png') }}, {{ asset('images/app/app-categories.png') }} 2x" type="image/png"/>
                                <img src="{{ asset('images/app/app-categories.png') }}"
                                     srcset=""
                                     title="دسته بندی" alt="دسته بندی"
                                     width="100%" height="auto"
                                     class="app-image"/>
                            </picture>
                        </div>
                        <div class="col-lg-12 col-md-8 col-sm-8 col-tm-6">
                            <div class="p-1 app-card shadow-sm">
                                <h3 class="app-text-red mt-3 mb-4">دسته بندی</h3>
                                دسته بندی تخصصی در 16 زمینه کالای دیجیتال
                            </div>
                        </div>
                    </div>
                </div>
                <div class="app-col">
                    <div class="row no-gutters text-center">
                        <div class="col-lg-12 col-md-4 col-sm-4 col-tm-6">
                            <picture>
                                <source srcset="{{ asset('images/app/app-shops.webp') }}, {{ asset('images/app/app-shops.webp') }} 2x" type="image/webp"/>
                                <source srcset="{{ asset('images/app/app-shops.png') }}, {{ asset('images/app/app-shops.png') }} 2x" type="image/png"/>
                                <img src="{{ asset('images/app/app-shops.png') }}"
                                     srcset=""
                                     title="فروشگاه ها" alt="فروشگاه ها"
                                     width="100%" height="auto"
                                     class="app-image"/>
                            </picture>
                        </div>
                        <div class="col-lg-12 col-md-8 col-sm-8 col-tm-6">
                            <div class="p-1 app-card shadow-sm">
                                <h3 class="app-text-red mt-3 mb-4">فروشگاه ها</h3>
                                بیش از 100 هزار کالای دیجیتال در 6000 فروشگاه در سراسر ایران
                            </div>
                        </div>
                    </div>
                </div>
                <div class="app-col">
                    <div class="row no-gutters text-center app-reverse">
                        <div class="col-lg-12 col-md-4 col-sm-4 col-tm-6">
                            <picture>
                                <source srcset="{{ asset('images/app/app-product.webp') }}, {{ asset('images/app/app-product.webp') }} 2x" type="image/webp"/>
                                <source srcset="{{ asset('images/app/app-product.png') }}, {{ asset('images/app/app-product.png') }} 2x" type="image/png"/>
                                <img src="{{ asset('images/app/app-product.png') }}"
                                     srcset=""
                                     title="صفحه کالا" alt="صفحه کالا"
                                     width="100%" height="auto"
                                     class="app-image"/>
                            </picture>
                        </div>
                        <div class="col-lg-12 col-md-8 col-sm-8 col-tm-6">
                            <div class="p-1 app-card shadow-sm">
                                <h3 class="app-text-red mt-3 mb-4">صفحه کالا</h3>
                                مشخصات کامل در مورد هر کالا و امکاناتی نظیر مقایسه و نمودار تغییر قیمت
                            </div>
                        </div>
                    </div>
                </div>
                <div class="app-col">
                    <div class="row no-gutters text-center">
                        <div class="col-lg-12 col-md-4 col-sm-4 col-tm-6">
                            <picture>
                                <source srcset="{{ asset('images/app/app-profile.webp') }}, {{ asset('images/app/app-profile.webp') }} 2x" type="image/webp"/>
                                <source srcset="{{ asset('images/app/app-profile.png') }}, {{ asset('images/app/app-profile.png') }} 2x" type="image/png"/>
                                <img src="{{ asset('images/app/app-profile.png') }}"
                                     srcset=""
                                     title="پروفایل" alt="پروفایل"
                                     width="100%" height="auto"
                                     class="app-image"/>
                            </picture>
                        </div>
                        <div class="col-lg-12 col-md-8 col-sm-8 col-tm-6">
                            <div class="p-1 app-card shadow-sm">
                                <h3 class="app-text-red mt-3 mb-4">پروفایل</h3>
                                دسترسی به اطلاعات فروشگاه ها، لوکیشن، شبکه های اجتماعی، تلفن و ...
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- links --}}
        <div class="row">
            <div class="app-col-2"></div>
            <div class="app-col-1">
                <div class="p-2 app-card-1 shadow-sm text-center">
                    <a href="https://play.google.com/store/apps/details?id=com.itbazar.app" target="_blank">
                        <span class="app-google-play"></span>
                        دریافت نسخه اندروید از <span class="font-weight-bold">گوگل پلی</span>
                    </a>
                </div>
            </div>
            <div class="app-col-1">
                <div class="p-2 app-card-1 shadow-sm text-center">
                    <a href="https://cafebazaar.ir/app/com.itbazar.app" target="_blank">
                        <span class="app-cafe-bazaar"></span>
                        دریافت نسخه اندروید از <span class="font-weight-bold">بازار</span>
                    </a>
                </div>
            </div>
            <div class="app-col-2"></div>
        </div>
    </div>
@endsection