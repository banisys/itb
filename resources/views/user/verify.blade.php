@extends('layouts.simple')

@section('content')
    <div class="container">
        <div class="simple-container">
            <div class="row no-gutters">
                <div class="col-xx-4 col-el-4 col-xl-5 col-lg-6 col-md-5 col-sm-12 col-tm-12 col-12">
                    <div class="simple-desc-panel">
                        <div class="row no-gutters">
                            <div class="col-xx-12 col-el-12 col-xl-12 col-lg-12 col-md-12 col-sm-6 col-tm-6 col-6">
                                <a href="{{ route('site.index') }}" alt="آی تی بازار" title="آی تی بازار">
                                    <picture>
                                        <source srcset="{{ asset('images/itbazar-logo/itbazar.com-logo-black-121x45.webp') }}">
                                        <source srcset="{{ asset('images/itbazar-logo/itbazar.com-logo-black-121x45.png') }}">

                                        <img src="{{ asset('images/itbazar-logo/itbazar.com-logo-black-121x45.png') }}"
                                             alt="آی تی بازار" title="آی تی بازار"
                                             style="width:auto;" />
                                    </picture>
                                </a>

                                <div class="mt-4 mb-4">{{ $user->name }} گرامی، قبل از اینکه بتوانید از امکانات پنل استفاده کنید لازم است موبایل و ایمیل شما تایید شود.</div>
                                <div class="text-center mb-4"><a href="{{ route('site.index') }}" class="btn btn-danger">بازگشت به صفحه اصلی</a></div>

                            </div>
                            <div class="col-xx-12 col-el-12 col-xl-12 col-lg-12 col-md-12 col-sm-6 col-tm-6 col-6">
                                <picture>
                                    {{--
                                    <source media="(max-width: 575px)" srcset="{{ asset('images/verify-165x243.webp') }}">
                                    <source media="(max-width: 575px)" srcset="{{ asset('images/verify-165x243.png') }}">

                                    <source media="(min-width: 576px) and (max-width: 991px)" srcset="{{ asset('verify/login-255x376.webp') }}">
                                    <source media="(min-width: 576px) and (max-width: 991px)" srcset="{{ asset('verify/login-255x376.png') }}">

                                    <source media="(min-width: 992px)" srcset="{{ asset('images/verify.webp') }}">
                                    <source media="(min-width: 992px)" srcset="{{ asset('images/verify.png') }}">--}}

                                    <img src="{{ asset('images/verify.png') }}"  />
                                </picture>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xx-8 col-el-8 col-xl-7 col-lg-6 col-md-7 col-sm-12 col-tm-12 col-12 bg-white">
                    <div class="simple-form-panel">

                        @component('layouts.components.messages') @endcomponent

                        <div class="mb-5">
                            <h2 class="box-title">
                                <i class="it it-mobile"></i> تایید شماره موبایل</h2>
                            @if (!$user->active_mobile)
                                <div class="alert alert-danger">
                                    یک کد 4 رقمی به موبایل شما پیامک شده است لطفا کد را در کادر زیر وارد کنید. اگر پیامک را دریافت نکردید از دکمه "ارسال مجدد پیامک کد فعال سازی" استفاده کنید.
                                </div>
                                <verifications
                                    enabled
                                    type="mobile"
                                    value="{{ $user->mobile }}"
                                    button-label="ارسال مجدد پیامک کد فعال سازی"
                                    verify-url="{{ route('user.verify') }}"
                                    resend-url="{{ route('user.send-code') }}"
                                    :seconds-to-resend="{{ $mobileActivationSeconds }}"></verifications>
                            @else
                                <div class="alert alert-success">
                                    موبایل شما تایید شده و نیازی نیست کاری انجام دهید.
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control text-center font-weight-bold is-valid" disabled value="{{ $user->mobile }}">
                                </div>
                            @endif
                        </div>

                        <div>
                            <h2 class="box-title"><i class="it it-email"></i> تایید آدرس ایمیل</h2>
                            @if (!$user->active_email)
                            <div class="alert alert-danger">
                                لینک فعال سازی به ایمیل زیر ارسال شده است. اگر ایمیلی دریافت نکردید پوشه spam را نیز چک کنید در غیر این صورت از دکمه "ارسال مجدد لینک فعال سازی ایمیل" استفاده کنید.
                            </div>
                            <verifications
                                type="email"
                                value="{{ $user->email }}"
                                button-label="ارسال مجدد لینک فعال سازی ایمیل"
                                verify-url="{{ route('user.verify') }}"
                                resend-url="{{ route('user.send-code') }}"
                                :seconds-to-resend="{{ $emailActivationSeconds }}"></verifications>
                            @else
                                <div class="alert alert-success">
                                    ایمیل شما تایید شده و نیازی نیست کاری انجام دهید.
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control text-center font-weight-bold is-valid" disabled value="{{ $user->email }}">
                                </div>
                            @endif
                        </div>


                        <div class="footer text-center text-sm p-2">
                            <a href="{{ route('site.terms') }}">قوانین و مقررات</a>
                            |
                            <a href="{{ route('site.contact1') }}">تماس با آی تی بازار</a>
                            |
                            <a href="{{ route('site.about') }}">درباره آی تی بازار</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
