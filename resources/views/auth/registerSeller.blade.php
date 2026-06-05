@extends('layouts.front')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('I am a seller') }}</div>

                    <div class="card-body">

                        {{--
                        <div class="alert alert-info">
                            کاربر گرامی، با عرض پوزش در حال بروزرسانی سایت هستیم تا ساعاتی دیگر با شما خواهیم بود.
                        </div>
                        --}}

                        <div>
                            @lang('If you are not a seller, do not fill this form, instead')
                            <a href="{{ route('site.user.create') }}">@lang('Click here')</a>
                        </div>

                        <hr/>

                        @component('layouts.components.messages') @endcomponent

                        <form method="POST" action="{{ route('site.seller.store') }}" id="{{ $captcha_form_id }}">
                            @csrf


                            <fieldset>
                                <legend>@lang('Seller Expert Info')</legend>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-4 col-form-label"><strong>@lang('FName & LName') <span
                                                class="text-danger">*</span></strong></label>
                                    <div class="col-sm-8">
                                        {{ Form::text('name', null, ['placeholder' => __('FName & LName'), 'class' => 'form-control', 'id' => 'name']) }}
                                        @if ($errors->has('name'))
                                            <span class="text-danger">@lang($errors->first('name'))</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="email" class="col-sm-4 col-form-label"><strong>@lang('Email') <span class="text-danger">*</span></strong></label>
                                    <div class="col-sm-8">
                                        {{ Form::email('email', null, ['placeholder' => __('Email'), 'class' => 'form-control', 'id' => 'email']) }}
                                        @if ($errors->has('email'))
                                            <span class="text-danger">@lang($errors->first('email'))</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="password"
                                           class="col-sm-4 col-form-label"><strong>@lang('Password') <span class="text-danger">*</span></strong></label>
                                    <div class="col-sm-8">
                                        {{ Form::password('password', ['placeholder' => __('Password'), 'class' => 'form-control', 'id' => 'password']) }}
                                        @if ($errors->has('password'))
                                            <span class="text-danger">@lang($errors->first('password'))</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="ret_password"
                                           class="col-sm-4 col-form-label"><strong>@lang('Confirm Password') <span
                                                class="text-danger">*</span></strong></label>
                                    <div class="col-sm-8">
                                        {{ Form::password('ret_password', ['placeholder' => __('Confirm Password'), 'class' => 'form-control', 'id' => 'ret_password']) }}
                                        @if ($errors->has('ret_password'))
                                            <span class="text-danger">@lang($errors->first('ret_password'))</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="gender"
                                           class="col-sm-4 col-form-label"><strong>@lang('Gender')</strong></label>
                                    <div class="col-sm-8">
                                        {{ Form::select('gender', ['male' => __('Male'), 'female' => __('Female')], null, ['placeholder' => __('Select from the list'), 'class' => 'form-control', 'id' => 'gender']) }}
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="birth_date"
                                           class="col-sm-4 col-form-label"><strong>@lang('Birth Date') <span
                                                class="text-danger">*</span></strong></label>
                                    <div class="col-sm-8">
                                        <date-picker name="birth_date" value="{{ (isset($user) ? $user->birth_date_fa : '') }}"></date-picker>
                                    </div>
                                </div>

                            </fieldset>

                            <fieldset>
                                <legend>@lang('Store Info')</legend>

                                <div class="form-group row">
                                    <label for="store_name" class="col-sm-4 col-form-label"><strong>@lang('Store Name') <span
                                                class="text-danger">*</span></strong></label>
                                    <div class="col-sm-8">
                                        {{ Form::text('store_name', null, ['placeholder' => __('Store Name'), 'class' => 'form-control', 'id' => 'store_name']) }}
                                        @if ($errors->has('store_name'))
                                            <span class="text-danger">@lang($errors->first('store_name'))</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="manager_name" class="col-sm-4 col-form-label"><strong>@lang('Manager Name') <span
                                                class="text-danger">*</span></strong></label>
                                    <div class="col-sm-8">
                                        {{ Form::text('manager_name', null, ['placeholder' => __('Manager Name'), 'class' => 'form-control', 'id' => 'manager_name']) }}
                                        @if ($errors->has('manager_name'))
                                            <span class="text-danger">@lang($errors->first('manager_name'))</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="manager_email" class="col-sm-4 col-form-label"><strong>@lang('Manager Email') <span
                                                class="text-danger">*</span></strong></label>
                                    <div class="col-sm-8">
                                        {{ Form::email('manager_email', null, ['placeholder' => __('Manager Email'), 'class' => 'form-control', 'id' => 'manager_email']) }}
                                        @if ($errors->has('manager_email'))
                                            <span class="text-danger">@lang($errors->first('manager_email'))</span>
                                        @endif
                                    </div>
                                </div>

                                {{-- city_id --}}
                                <div class="form-group row">
                                    <label for="city_id"
                                           class="col-sm-4 col-form-label"><strong>@lang('City') <span
                                                class="text-danger">*</span></strong></label>
                                    <div class="col-sm-8">
                                        {{ Form::select('city_id', $states, null, ['placeholder' => __('Select from the list'), 'class' => 'form-control', 'id' => 'city_id']) }}
                                        <city-pre-code-setter city-selector="#city_id" pre-fax-selector="#pre_fax"
                                                              pre-tel-selector="#pre_tel"
                                                              :data="{{ json_encode($pre_codes) }}"></city-pre-code-setter>
                                        @if ($errors->has('city_id'))
                                            <span class="text-danger">@lang($errors->first('city_id'))</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="fax" class="col-xl-2 col-sm-4 col-form-label"><strong>@lang('Address') <span class="text-danger">*</span></strong></label>
                                    <div class="col-xl-10 col-sm-8">
                                        {{ Form::textArea('address', null, ['placeholder' => __('Do not write city here!'), 'class' => 'form-control', 'id' => 'address', 'rows' => 3]) }}
                                        @if ($errors->has('address'))
                                            <span class="text-danger">@lang($errors->first('address'))</span>
                                        @endif
                                    </div>
                                </div>

                                {{-- tel --}}
                                <div class="form-group row">
                                    <label for="tel" class="col-sm-4 col-form-label"><strong>@lang('TEL') <span
                                                class="text-danger">*</span></strong></label>
                                    <div class="col-sm-8">
                                        <div class="row no-gutters">
                                            <div class="col-10">
                                                {{ Form::text('tel', null, ['placeholder' => __('TEL'), 'class' => 'form-control en', 'id' => 'tel']) }}
                                                @if ($errors->has('tel'))
                                                    <span class="text-danger">@lang($errors->first('tel'))</span>
                                                @endif
                                            </div>
                                            <div class="col-2">
                                                <input type="text" id="pre_tel" name="pre_tel" value="{{ old('pre_tel') }}"
                                                       class="form-control en ml-1">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- mobile --}}
                                <div class="form-group row">
                                    <label for="mobile"
                                           class="col-sm-4 col-form-label"><strong>@lang('Mobile') <span
                                                class="text-danger">*</span></strong></label>
                                    <div class="col-sm-8">
                                        {{ Form::text('mobile', null, ['placeholder' => __('Mobile'), 'class' => 'form-control', 'id' => 'mobile']) }}
                                        @if ($errors->has('mobile'))
                                            <span class="text-danger">@lang($errors->first('mobile'))</span>
                                        @endif
                                    </div>
                                </div>

                                {{-- mobile_public --}}
                                <div class="form-group row">
                                    <label for="mobile_public"
                                           class="col-sm-4 col-form-label"><strong>نمایش موبایل</strong></label>
                                    <div class="col-sm-8">
                                        <div class="custom-control custom-radio">
                                            <div class="row">
                                                <div class="col-xl-6 col-lg-6 col-12">
                                                    <input type="radio" id="mobile_public-1" name="mobile_public"
                                                           {{ (old('mobile_public') === '1' || old('mobile_public') === null) ? 'checked' : '' }}
                                                           value="1" class="custom-control-input">
                                                    <label for="mobile_public-1" class="custom-control-label">بلی</label>
                                                </div>
                                                <div class="col-xl-6 col-lg-6 col-12">
                                                    <input type="radio" id="mobile_public-0" name="mobile_public"
                                                           {{ (old('mobile_public') === '0') ? 'checked' : '' }}
                                                           value="0" class="custom-control-input">
                                                    <label for="mobile_public-0" class="custom-control-label">خیر</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- fax --}}
                                <div class="form-group row">
                                    <label for="fax" class="col-sm-4 col-form-label"><strong>@lang('Fax')</strong></label>
                                    <div class="col-sm-8">
                                        <div class="row no-gutters">
                                            <div class="col-10">
                                                {{ Form::text('fax', null, ['placeholder' => __('Fax'), 'class' => 'form-control en', 'id' => 'fax']) }}
                                            </div>
                                            <div class="col-2">
                                                <input type="text" id="pre_fax" name="pre_fax" value="{{ old('pre_fax') }}"
                                                       class="form-control en ml-1">
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="form-group row">
                                    <label for="activity_description"
                                           class="col-xl-2 col-sm-4 col-form-label"><strong>@lang('Activity Description')</strong></label>
                                    <div class="col-xl-10 col-sm-8">
                                        {{ Form::textArea('activity_description', null, ['placeholder' => __('Activity Description'), 'class' => 'form-control', 'id' => 'activity_description', 'rows' => 6]) }}
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="website" class="col-sm-4 col-form-label"><strong>@lang('Website')</strong></label>
                                    <div class="col-sm-8">
                                        {{ Form::url('website', null, ['placeholder' => __('http://'), 'class' => 'form-control en', 'id' => 'website']) }}
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="telegram" class="col-sm-4 col-form-label"><strong>@lang('Telegram')</strong></label>
                                    <div class="col-sm-8">
                                        {{ Form::url('telegram', null, ['placeholder' => __('https://'), 'class' => 'form-control en', 'id' => 'telegram']) }}
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="linkedin" class="col-sm-4 col-form-label"><strong>@lang('Linkedin')</strong></label>
                                    <div class="col-sm-8">
                                        {{ Form::url('linkedin', null, ['placeholder' => __('https://'), 'class' => 'form-control en', 'id' => 'linkedin']) }}
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="instagram" class="col-sm-4 col-form-label"><strong>@lang('Instagram')</strong></label>
                                    <div class="col-sm-8">
                                        {{ Form::url('instagram', null, ['placeholder' => __('https://'), 'class' => 'form-control en', 'id' => 'instagram']) }}
                                    </div>
                                </div>
                            </fieldset>

                            <div class="form-group row mb-0">
                                <div class="col-md-6 offset-md-4">

                                    @if (\App\Models\Setting::get('recaptcha.status') == 1)
                                        <button data-sitekey="{{ \App\Models\Setting::get('recaptcha.sitekey') }}"
                                                data-callback="onSubmit{{ $captcha_form_id }}"
                                                data-badge="inline" class="g-recaptcha btn btn-info mr-1">@lang('Register')</button>
                                    @else
                                        <button type="submit" class="btn btn-info mr-1">@lang('Register')</button>
                                    @endif

                                    <a href="{{ route('site.index') }}" class="btn btn-secondary">
                                        {{ __('Cancel') }}
                                    </a>
                                </div>
                            </div>

                        </form>

                        <hr/>

                        <div>
                            @lang('Registered before?')
                            <a href="{{ route('login') }}">@lang('Login here.')</a>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

