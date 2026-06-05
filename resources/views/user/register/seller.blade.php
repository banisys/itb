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
                                    <li>حضور در جمع بزرگان بازار آی تی ایران</li>
                                    <li>برندینگ، معرفی کالا و خدمات در اولین سایت <span class="num-fa">100%</span> تخصصی
                                        محصولات آی تی ایران
                                    </li>
                                    <li>افزایش فروش به مصرف کننده نهایی (بیش از ده ها هزار بازدید کننده روزانه)</li>
                                    <li>افزایش فروش و ایجاد ارتباطات با همکاران با حضور (بیش از <span class="num-fa">6400</span>
                                        شرکت و فروشگاه )
                                    </li>
                                    <li>افزایش فروش به سازمانها و ارگانهای دولتی</li>
                                    <li> افزایش بازدید و ورودی فروشگاه اینترنتی</li>
                                    <li> پشتیبانی ویژه برای تولید کنندگان داخلی</li>
                                    <li>تسهیل به روز رسانی قیمت کالاها با استفاده از ربات قیمت خوان</li>
                                </ul>
                            </div>
                            <div class="col-xx-12 col-el-12 col-xl-12 col-lg-12 col-md-12 col-sm-6 col-tm-6 col-6">
                                <picture>
                                    <source media="(max-width: 575px)"
                                            srcset="{{ asset('images/register-seller-165x243.webp') }}">
                                    <source media="(max-width: 575px)"
                                            srcset="{{ asset('images/register-seller-165x243.png') }}">

                                    <source media="(min-width: 576px) and (max-width: 991px)"
                                            srcset="{{ asset('images/register-seller-255x376.webp') }}">
                                    <source media="(min-width: 576px) and (max-width: 991px)"
                                            srcset="{{ asset('images/register-seller-255x376.png') }}">

                                    <source media="(min-width: 992px)"
                                            srcset="{{ asset('images/register-seller.webp') }}">
                                    <source media="(min-width: 992px)"
                                            srcset="{{ asset('images/register-seller.png') }}">

                                    <img src="{{ asset('images/register-seller.png') }}">
                                </picture>
                            </div>
                        </div>
                        <p class="text-center font-weight-bold text-secondary">
                            آیا شما یک کاربر هستید؟
                            <a href="{{ route('site.user.create') }}" class="font-weight-bold text-primary">
                                ثبت نام کاربر
                            </a>
                        </p>
                    </div>
                </div>
                <div class="col-xx-8 col-el-8 col-xl-7 col-lg-6 col-md-7 col-sm-12 col-tm-12 col-12 bg-white">
                    <div class="simple-form-panel">
                        <h1>ثبت فروشگاه</h1>

                        @component('layouts.components.messages') @endcomponent

                        <form method="POST" action="{{ route('user.seller.store') }}" id="{{ $captcha_form_id }}">
                            @csrf

                            <fieldset>
                                <legend class="mb-3">اطلاعات رابط فروشگاه</legend>

                                <div class="row">
                                    <div class="col-xx-6 col-el-6 col-xl-6">
                                        {{-- name --}}
                                        <div class="form-group">
                                            <input id="name" type="text"
                                                   class="form-control @error('name') is-invalid @enderror {{ old('name') ? 'is-valid' : '' }}"
                                                   name="name" value="{{ old('name') }}" required autofocus
                                                   placeholder="نام و نام خانوادگی">

                                            @error('name')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>@lang($message)</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-xx-6 col-el-6 col-xl-6">
                                        {{-- email --}}
                                        <div class="form-group">
                                            <input id="email" type="email"
                                                   class="form-control @error('email') is-invalid @enderror {{ old('email') ? 'is-valid' : '' }}"
                                                   name="email" required autocomplete="email"
                                                   autofocus
                                                   placeholder="ایمیل"
                                                   @if($user->email)
                                                       value="{{$user->email}}"
                                                   disabled
                                            @else
                                                       value="{{ old('email') }}"
                                                   @endif
                                            >

                                            @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>@lang($message)</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                {{-- mobile --}}
                                {{-- show_mobile --}}
                                <div class="row">
                                    <div class="col-xx-6 col-el-6 col-xl-6">
                                        {{-- mobile --}}
                                        <div class="form-group">

                                            <input
                                                    value="{{$user->mobile}}"
                                                    id="mobile" type="text"
                                                    class="num-fa form-control @error('mobile') is-invalid @enderror {{ old('mobile') ? 'is-valid' : '' }}"
                                                    name="mobile" required
                                                    placeholder="موبایل" disabled>
                                            @error('mobile')
                                            <span class="invalid-feedback" role="alert">
                                                            <strong>@lang($message)</strong>
                                                        </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-xx-6 col-el-6 col-xl-6">
                                        <div class="form-group">
                                            {{-- show_mobile --}}
                                            <select name="show_mobile" id="show_mobile"
                                                    class="form-control @error('show_mobile') is-invalid @enderror {{ old('show_mobile') ? 'is-valid' : '' }}"
                                                    required>
                                                <option value="1" {{old('show_mobile') == '1' ? 'selected="selected"' : ''}}>
                                                    موبایل نمایش داده شود
                                                </option>
                                                <option value="0" {{old('show_mobile') == '0' ? 'selected="selected"' : ''}}>
                                                    عدم نمایش موبایل
                                                </option>
                                            </select>

                                            @error('show_mobile')
                                            <span class="invalid-feedback" role="alert">
                                                            <strong>@lang($message)</strong>
                                                        </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>


                                {{-- gender --}}
                                {{-- birth_date
                                <div class="row">
                                    <div class="col-xx-6 col-el-6 col-xl-6">
                                        <div class="form-group">
                                            <select name="gender" id="gender"
                                                    class="form-control @error('gender') is-invalid @enderror {{ old('gender') ? 'is-valid' : '' }}"
                                                    required>
                                                <option value="">جنسیت</option>
                                                <option value="male" {{old('gender') === 'male' ? 'selected="selected"' : ''}}>مرد</option>
                                                <option value="female" {{old('gender') === 'female' ? 'selected="selected"' : ''}}>زن
                                                </option>
                                            </select>
                                            @if ($errors->has('gender'))
                                                <span class="text-danger">@lang($errors->first('gender'))</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-xx-6 col-el-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="birth_date" style="display: none">birth_date</label>
                                            <date-picker id="birth_date" name="birth_date" value="{{ old('birth_date') }}"
                                                         placeholder="تاریخ تولد"></date-picker>

                                            @error('birth_date')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>@lang($message)</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                            --}}

                            </fieldset>
                            <fieldset class="mt-3">
                                <legend class="mb-3">اطلاعات فروشگاه</legend>
                                {{-- store_name --}}
                                <div class="form-group">
                                    <input id="store_name" type="text"
                                           class="form-control @error('store_name') is-invalid @enderror {{ old('store_name') ? 'is-valid' : '' }}"
                                           name="store_name" value="{{ old('store_name') }}" required
                                           placeholder="نام فروشگاه">

                                    @error('store_name')
                                    <span class="invalid-feedback" role="alert">
                                                    <strong>@lang($message)</strong>
                                                </span>
                                    @enderror
                                </div>

                                {{-- manager_name
                                <div class="form-group">
                                    <input id="manager_name" type="text"
                                           class="form-control @error('manager_name') is-invalid @enderror {{ old('manager_name') ? 'is-valid' : '' }}"
                                           name="manager_name" value="{{ old('manager_name') }}" required
                                           placeholder="نام مدیریت">

                                    @error('manager_name')
                                    <span class="invalid-feedback" role="alert">
                                                <strong>@lang($message)</strong>
                                            </span>
                                    @enderror
                                </div>
                                --}}

                                {{-- manager_email
                                <div class="form-group">
                                    <input id="manager_email" type="email"
                                           class="form-control @error('manager_email') is-invalid @enderror {{ old('manager_email') ? 'is-valid' : '' }}"
                                           name="manager_email" value="{{ old('manager_email') }}" required autocomplete="email"
                                           placeholder="ایمیل مدیر">

                                    @error('manager_email')
                                    <span class="invalid-feedback" role="alert">
                                                    <strong>@lang($message)</strong>
                                                </span>
                                    @enderror
                                </div>
                                --}}

                                {{-- city_id --}}
                                {{-- tel --}}
                                <div class="row">
                                    <div class="col-xx-6 col-el-6 col-xl-6">
                                        {{-- city_id --}}
                                        <div class="form-group">
                                            <select name="city_id" id="city_id"
                                                    @change.prevent="setCityPreCode($event, '#pre_tel', '#pre_fax')"
                                                    class="form-control @error('city_id') is-invalid @enderror {{ old('city_id') ? 'is-valid' : '' }}"
                                                    required>
                                                <option value="">شهر</option>
                                                @foreach ($states as $state)
                                                    <optgroup label="{{ $state->name }}" data-code="{{ $state->code }}">
                                                        @foreach ($state->cities as $city)
                                                            <option
                                                                    value="{{ $city->id }}" {{old('city_id') == $city->id ? 'selected="selected"' : ''}}>{{ $city->name }}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('city_id'))
                                                <span class="text-danger">@lang($errors->first('city_id'))</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-xx-6 col-el-6 col-xl-6">
                                        {{-- tel --}}
                                        <div class="form-group">
                                            <div class="row no-gutters">
                                                <div class="col-xx-9 col-el-9 col-xl-9 col-lg-9 col-md-9 col-sm-9 col-tm-9 col-im-9 col-9">
                                                    <input type="text" name="tel" id="tel"
                                                           class="ori form-control @error('tel') is-invalid @enderror {{ old('tel') ? 'is-valid' : '' }}"
                                                           placeholder="تلفن" required autocomplete
                                                           value="{{ old('tel') }}"/>

                                                    @error('tel')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>@lang($message)</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-xx-3 col-el-3 col-xl-3 col-lg-3 col-md-3 col-sm-3 col-tm-3 col-im-3 col-3">
                                                    <input type="text"
                                                           class="form-control text-center input-group-text pre"
                                                           id="pre_tel"
                                                           name="pre_tel" autocomplete
                                                           value="{{ old('pre_tel') }}"/>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                {{-- address --}}
                                <div class="form-group">
                                            <textarea id="address"
                                                      class="form-control @error('address') is-invalid @enderror {{ old('address') ? 'is-valid' : '' }}"
                                                      name="address" rows="3" autocomplete="address" required
                                                      placeholder="آدرس (در این کادر آدرس را بدون نوشتن شهر، وارد کنید.)">{{ old('address') }}</textarea>

                                    @error('address')
                                    <span class="invalid-feedback" role="alert">
                                                    <strong>@lang($message)</strong>
                                                </span>
                                    @enderror
                                </div>

                                {{-- map --}}
                                <div class="form-group">
                                    <my-map :lat="{{ old('lat') ?? 35.72196594077845 }}"
                                            :lon="{{ old('lon') ?? 51.40460313139571 }}" :zoom="15"></my-map>
                                    <input id="lat" name="lat" type="hidden" value="{{ old('lat') }}">
                                    <input id="lon" name="lon" type="hidden" value="{{ old('lon') }}">
                                </div>

                                {{-- fax --
                                <div class="row">
                                    <div class="col-xx-6 col-el-6 col-xl-6 col-lg-12 col-md-12 col-sm-12 col-tm-12 col-im-12 col-12">
                                    </div>
                                    <div class="col-xx-6 col-el-6 col-xl-6 col-lg-12 col-md-12 col-sm-12 col-tm-12 col-im-12 col-12">

                                        <div class="form-group">
                                            <div class="row no-gutters">
                                                <div class="col-xx-9 col-el-9 col-xl-9 col-lg-9 col-md-9 col-sm-9 col-tm-9 col-im-9 col-9">
                                                    <input type="text" name="fax" id="fax" class="ori form-control @error('fax') is-invalid @enderror {{ old('fax') ? 'is-valid' : '' }}"
                                                           placeholder="فکس" autocomplete value="{{ old('fax') }}" />

                                                    @error('fax')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>@lang($message)</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-xx-3 col-el-3 col-xl-3 col-lg-3 col-md-3 col-sm-3 col-tm-3 col-im-3 col-3">
                                                    <input type="text" class="form-control text-center input-group-text pre" id="pre_fax"
                                                           name="pre_fax" autocomplete value="{{ old('pre_fax') }}" />
                                                </div>
                                            </div>
                                        </div>

                                        @error('fax')
                                        <span class="invalid-feedback" role="alert">
                                                        <strong>@lang($message)</strong>
                                                    </span>
                                        @enderror

                                    </div>
                                </div>
                                --}}

                                {{-- activity_description
                                <div class="form-group">
                                            <textarea id="activity_description"
                                                      class="form-control @error('activity_description') is-invalid @enderror {{ old('activity_description') ? 'is-valid' : '' }}"
                                                      name="activity_description" rows="6" autocomplete="activity_description"
                                                      placeholder="شرح فعالیت">{{ old('activity_description') }}</textarea>

                                    @error('activity_description')
                                    <span class="invalid-feedback" role="alert">
                                                    <strong>@lang($message)</strong>
                                                </span>
                                    @enderror
                                </div>
                                --}}

                                {{-- website --}}
                                {{-- telegram --}}
                                <div class="row">
                                    <div class="col-xx-6 col-el-6 col-xl-6">
                                        {{-- website --}}
                                        <div class="form-group">
                                            <input id="website" type="url"
                                                   class="form-control @error('website') is-invalid @enderror {{ old('website') ? 'is-valid' : '' }}"
                                                   name="website" value="{{ old('website') }}" autocomplete
                                                   placeholder="وب سایت (مثال: https://www.itbazar.com)">

                                            @error('website')
                                            <span class="invalid-feedback" role="alert">
                                                            <strong>@lang($message)</strong>
                                                        </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-xx-6 col-el-6 col-xl-6">
                                        {{-- instagram --}}
                                        <div class="form-group">
                                            <input id="instagram" type="url"
                                                   class="form-control @error('instagram') is-invalid @enderror {{ old('instagram') ? 'is-valid' : '' }}"
                                                   name="instagram" value="{{ old('instagram') }}" autocomplete
                                                   placeholder="اینستاگرام">

                                            @error('instagram')
                                            <span class="invalid-feedback" role="alert">
                                                            <strong>@lang($message)</strong>
                                                        </span>
                                            @enderror
                                        </div>


                                    </div>
                                </div>


                                {{-- linkedin
                                {{-- telegram
                                <div class="row">
                                    <div class="col-xx-6 col-el-6 col-xl-6">
                                        {{-- linkedin
                                        <div class="form-group">
                                            <input id="linkedin" type="url"
                                                   class="form-control @error('linkedin') is-invalid @enderror {{ old('linkedin') ? 'is-valid' : '' }}"
                                                   name="linkedin" value="{{ old('linkedin') }}" autocomplete
                                                   placeholder="لینکداین">

                                            @error('linkedin')
                                            <span class="invalid-feedback" role="alert">
                                                            <strong>@lang($message)</strong>
                                                        </span>
                                            @enderror
                                        </div>

                                    </div>
                                    <div class="col-xx-6 col-el-6 col-xl-6">
                                        {{-- telegram
                                        <div class="form-group">
                                            <input id="telegram" type="url"
                                                   class="form-control @error('telegram') is-invalid @enderror {{ old('telegram') ? 'is-valid' : '' }}"
                                                   name="telegram" value="{{ old('telegram') }}" autocomplete
                                                   placeholder="تلگرام">

                                            @error('telegram')
                                            <span class="invalid-feedback" role="alert">
                                                            <strong>@lang($message)</strong>
                                                        </span>
                                            @enderror
                                        </div>

                                    </div>
                                </div>
                                --}}


                            </fieldset>

                            <div class="form-row mt-3 mb-3">
                                <div class="form-group custom-control custom-checkbox">
                                    <input id="agreement" name="agreement" type="checkbox"
                                           value="1"
                                           class="custom-control-input" {{ old('agreement') ? 'checked' : '' }}>
                                    <label for="agreement" class="custom-control-label">متن
                                        <a href="https://www.itbazar.com/terms-of-service" target="_blank"
                                           class="font-weight-bold text-primary" rel="nofollow noopener">قوانین و
                                            مقررات</a>
                                        را مطالعه کرده و می پذیرم.</label>

                                    @error('agreement')
                                    <span class="invalid-feedback" role="alert">
                                                    <strong>@lang($message)</strong>
                                                </span>
                                    @enderror
                                </div>
                            </div>

                            {{-- captcha && submit --}}
                            <div class="form-group">
                                @if (\App\Models\Setting::get('recaptcha.status') == 1)
                                    <button data-sitekey="{{ \App\Models\Setting::get('recaptcha.sitekey') }}"
                                            data-callback="onSubmit{{ $captcha_form_id }}"
                                            data-badge="inline" class="g-recaptcha btn btn-primary pr-5 pl-5">
                                        ثبت نام
                                    </button>
                                @else
                                    <button class="btn btn-primary pr-5 pl-5">ثبت نام</button>
                                @endif
                            </div>

                        </form>

                        <div>
                            <hr/>
                            قبلا در آی تی بازار ثبت نام کرده اید؟
                            <a href="{{ route('login') }}" class="font-weight-bold text-primary"
                               rel="nofollow noopener">وارد شوید</a>
                        </div>

                        <div class="alert alert-info mt-3">
                            در صورتی که برای ثبت نام مشکل دارید با ما تماس بگیرید:<br/>
                            تلفن:
                            <a href="tel:02188951633" rel="nofollow" class="text-primary num-fa">02188951633</a><br/>

                            <div class="num-fa">
                                ساعات پاسخگویی شنبه تا چهارشنبه 09:00 صبح الی 05:30 بعد از ظهر و پنج شنبه ها 09:00 صبح
                                الی 02:00 بعد از ظهر
                            </div>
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
