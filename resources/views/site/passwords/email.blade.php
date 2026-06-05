@extends('layouts.simple')

@section('content')
    <div class="container">
        <div class="simple-container">
            <div class="row no-gutters">
                <div class="col-xx-4 col-el-4 col-xl-5 col-lg-6 col-md-5 col-sm-12 col-tm-12 col-12">
                    <div class="simple-desc-panel">
                        <div class="row no-gutters">
                            <div class="col-xx-12 col-el-12 col-xl-12 col-lg-12 col-md-12 col-sm-6 col-tm-6 col-6">
                                <a href="{{ route('site.index') }}" title="آی تی بازار">
                                    <picture>
                                        <source srcset="{{ asset('images/itbazar-logo/itbazar.com-logo-black-102x48.webp') }}, {{ asset('images/itbazar-logo/itbazar.com-logo-black-102x48-2x.webp') }} 2x, {{ asset('images/itbazar-logo/itbazar.com-logo-black-102x48-1-5x.webp') }} 1.5x" type="image/webp">
                                        <source srcset="{{ asset('images/itbazar-logo/itbazar.com-logo-black-102x48.png') }}, {{ asset('images/itbazar-logo/itbazar.com-logo-black-102x48-2x.png') }} 2x, {{ asset('images/itbazar-logo/itbazar.com-logo-black-102x48-1-5x.png') }} 1.5x" type="image/png">
                                        <img src="{{ asset('images/itbazar-logo/itbazar.com-logo-black-102x48.png') }}"
                                             srcset="{{ asset('images/itbazar-logo/itbazar.com-logo-black-102x48.png') }}, {{ asset('images/itbazar-logo/itbazar.com-logo-black-102x48-2x.png') }} 2x, {{ asset('images/itbazar-logo/itbazar.com-logo-black-102x48-1-5x.png') }} 1.5x"
                                             loading="lazy"
                                             width="102" height="48"
                                             alt="آی تی بازار" title="آی تی بازار" />
                                    </picture>
                                </a>
                                <div class="mt-5">آدرس ایمیلتان را وارد کنید تا لینک تغییر رمز عبور برای شما ایمیل شود.</div>
                            </div>
                            <div class="col-xx-12 col-el-12 col-xl-12 col-lg-12 col-md-12 col-sm-6 col-tm-6 col-6">
                                <picture>
                                    <source media="(max-width: 575px)" srcset="{{ asset('images/password-request-165x243.webp') }}">
                                    <source media="(max-width: 575px)" srcset="{{ asset('images/password-request-165x243.png') }}">

                                    <source media="(min-width: 576px) and (max-width: 991px)" srcset="{{ asset('images/password-request-255x376.webp') }}">
                                    <source media="(min-width: 576px) and (max-width: 991px)" srcset="{{ asset('images/password-request-255x376.png') }}">

                                    <source media="(min-width: 992px)" srcset="{{ asset('images/password-request.webp') }}">
                                    <source media="(min-width: 992px)" srcset="{{ asset('images/password-request.png') }}">

                                    <img alt="فراموشی رمز عبور" src="{{ asset('images/password-request.png') }}" />
                                </picture>
                            </div>
                        </div>

                        <div>
                            کاربر جدید هستید؟
                            <a href="{{ route('site.seller.create') }}" class="font-weight-bold text-primary">ثبت فروشگاه</a>
                            |
                            <a href="{{ route('site.user.create') }}" class="font-weight-bold text-primary">ثبت نام کاربر</a>
                        </div>
                    </div>
                </div>
                <div class="col-xx-8 col-el-8 col-xl-7 col-lg-6 col-md-7 col-sm-12 col-tm-12 col-12 bg-white">
                    <div class="simple-form-panel">
                        <h1>بازیابی رمز عبور</h1>

                        @component('layouts.components.messages') @endcomponent

                        <form method="POST" action="{{ route('password.email') }}" id="{{ $captcha_form_id }}">
                            @csrf

                            <div class="form-group">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                       name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                                       placeholder="ایمیل">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>@lang($message)</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                @if (\App\Models\Setting::get('recaptcha.status') == 1)
                                    <button data-sitekey="{{ \App\Models\Setting::get('recaptcha.sitekey') }}"
                                            data-callback="onSubmit{{ $captcha_form_id }}"
                                            data-badge="inline" class="g-recaptcha btn btn-primary pr-5 pl-5">ارسال لینک بازیابی رمز عبور</button>
                                @else
                                    <button class="btn btn-primary pr-5 pl-5" type="submit">ارسال لینک تغییر رمز عبور</button>
                                @endif
                            </div>

                        </form>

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
