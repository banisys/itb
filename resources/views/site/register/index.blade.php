@extends('layouts.simple')

@section('content')
    <div class="container">
        <div class="simple-container">
            <div class="row no-gutters">
                <div class="col-xx-4 col-el-4 col-xl-5 col-lg-6 col-md-5 col-sm-none col-tm-none col-none">
                    <div class="simple-desc-panel">
                        <div class="row no-gutters">
                            <div class="col-xx-12 col-el-12 col-xl-12 col-lg-12 col-md-12 col-sm-6 col-tm-6 col-6">
                                <a href="{{ route('site.index') }}" title="آی تی بازار">
                                    <picture>
                                        <source srcset="{{ asset('images/itbazar-logo/itbazar.com-logo-black-102x48.webp') }}, {{ asset('images/itbazar-logo/itbazar.com-logo-black-102x48-2x.webp') }} 2x, {{ asset('images/itbazar-logo/itbazar.com-logo-black-102x48-1-5x.webp') }} 1.5x"
                                                type="image/webp">
                                        <source srcset="{{ asset('images/itbazar-logo/itbazar.com-logo-black-102x48.png') }}, {{ asset('images/itbazar-logo/itbazar.com-logo-black-102x48-2x.png') }} 2x, {{ asset('images/itbazar-logo/itbazar.com-logo-black-102x48-1-5x.png') }} 1.5x"
                                                type="image/png">
                                        <img src="{{ asset('images/itbazar-logo/itbazar.com-logo-black-102x48.png') }}"
                                             srcset="{{ asset('images/itbazar-logo/itbazar.com-logo-black-102x48.png') }}, {{ asset('images/itbazar-logo/itbazar.com-logo-black-102x48-2x.png') }} 2x, {{ asset('images/itbazar-logo/itbazar.com-logo-black-102x48-1-5x.png') }} 1.5x"
                                             loading="lazy"
                                             width="102" height="48"
                                             alt="آی تی بازار" title="آی تی بازار"/>
                                    </picture>
                                </a>
                                <h5 class="mt-3">چرا آی تی بازار؟</h5>
                                <ul class="text-secondary">
                                    <li>ذره بین مقایسه قیمت فروشگاه های بازار آی تی</li>
                                    <li>آگاهی از تخفیف بیش از <span class="num-fa">6400</span> فروشگاه آی تی در سراسر
                                        کشور
                                    </li>
                                    <li>امکان مقایسه قیمت و خرید از ارزانترین فروشگاه</li>
                                    <li>امکان خرید آنلاین و تحویل درب منزل از فروشگاه های اینترنتی</li>
                                    <li>آگاهی از بروزترین مقالات بازار آی تی</li>
                                </ul>
                            </div>
                            <div class="col-xx-12 col-el-12 col-xl-12 col-lg-12 col-md-12 col-sm-6 col-tm-6 col-6">
                                <picture>
                                    <source media="(max-width: 575px)"
                                            srcset="{{ asset('images/register-user-165x243.webp') }}">
                                    <source media="(max-width: 575px)"
                                            srcset="{{ asset('images/register-user-165x243.png') }}">

                                    <source media="(min-width: 576px) and (max-width: 991px)"
                                            srcset="{{ asset('images/register-user-255x376.webp') }}">
                                    <source media="(min-width: 576px) and (max-width: 991px)"
                                            srcset="{{ asset('images/register-user-255x376.png') }}">

                                    <source media="(min-width: 992px)"
                                            srcset="{{ asset('images/register-user.webp') }}">
                                    <source media="(min-width: 992px)" srcset="{{ asset('images/register-user.png') }}">

                                    <img src="{{ asset('images/register-user.png') }}"/>
                                </picture>
                            </div>
                        </div>
                        <p class="text-center font-weight-bold text-secondary">
                            آیا شما فروشنده هستید؟
                            <a href="{{ route('site.seller.create') }}" class="font-weight-bold text-primary">
                                ثبت فروشگاه
                            </a>
                        </p>
                    </div>
                </div>
                <div class="col-xx-8 col-el-8 col-xl-7 col-lg-6 col-md-7 col-sm-12 col-tm-12 col-12 bg-white">
                    <div class="simple-form-panel">
                        @component('layouts.components.messages') @endcomponent


                        <otp-login-form
                                @if(isset($route))
                                    :route="'{{$route}}'"
                                @endif
                                :main-title="'{{$title}}'"
                                :btn-title="'{{$title}}'"></otp-login-form>

                        <div>
                            قبلا در آی تی بازار ثبت نام کرده اید؟
                            <a href="{{ route('login') }}" class="font-weight-bold text-primary">وارد شوید</a>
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
