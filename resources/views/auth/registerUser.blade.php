@extends('layouts.front')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('I am an user') }}</div>

                    <div class="card-body">

                        {{--
                        <div class="alert alert-info">
                            کاربر گرامی، با عرض پوزش در حال بروزرسانی سایت هستیم تا ساعاتی دیگر با شما خواهیم بود.
                        </div>
                        --}}

                        <div>
                            @lang('If you are a seller, do not fill this form, instead')
                            <a href="{{ route('site.seller.create') }}">@lang('Click here')</a>
                        </div>
                        <hr />

                        @component('layouts.components.messages') @endcomponent

                        <form method="POST" action="{{ route('site.user.store') }}" id="{{ $captcha_form_id }}">
                            @csrf

                            <div class="form-group row">
                                <label for="name" class="col-sm-4 col-form-label"><strong>@lang('FName & LName') <span class="text-danger">*</span></strong></label>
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
                                <label for="mobile"
                                       class="col-sm-4 col-form-label"><strong>@lang('Mobile') <span class="text-danger">*</span></strong></label>
                                <div class="col-sm-8">
                                    {{ Form::text('mobile', null, ['placeholder' => __('Mobile'), 'class' => 'form-control', 'id' => 'mobile']) }}
                                    @if ($errors->has('mobile'))
                                        <span class="text-danger">@lang($errors->first('mobile'))</span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="city_id"
                                       class="col-sm-4 col-form-label"><strong>@lang('City') <span class="text-danger">*</span></strong></label>
                                <div class="col-sm-8">
                                    {{ Form::select('city_id', $states, null, ['placeholder' => __('Select from the list'), 'class' => 'form-control', 'id' => 'city_id']) }}
                                    @if ($errors->has('city_id'))
                                        <span class="text-danger">@lang($errors->first('city_id'))</span>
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
                                       class="col-sm-4 col-form-label"><strong>@lang('Birth Date')</strong></label>
                                <div class="col-sm-8">
                                    <date-picker name="birth_date" value="{{ (isset($user) ? $user->birth_date_fa : '') }}"></date-picker>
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
                                       class="col-sm-4 col-form-label"><strong>@lang('Confirm Password') <span class="text-danger">*</span></strong></label>
                                <div class="col-sm-8">
                                    {{ Form::password('ret_password', ['placeholder' => __('Confirm Password'), 'class' => 'form-control', 'id' => 'ret_password']) }}
                                    @if ($errors->has('ret_password'))
                                        <span class="text-danger">@lang($errors->first('ret_password'))</span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <div class="col-md-6 offset-md-4">

                                    @if (\App\Models\Setting::get('recaptcha.status') == 1)
                                        <button data-sitekey="{{ \App\Models\Setting::get('recaptcha.sitekey') }}" data-callback="onSubmit{{ $captcha_form_id }}"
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

                        <hr />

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
