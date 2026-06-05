@extends('layouts.front')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card card-default">
                    <div class="card-header">@lang('Login')</div>

                    <div class="card-body">
                        {{--
                        <div class="alert alert-info">
                            کاربر گرامی، با عرض پوزش در حال بروزرسانی سایت هستیم تا ساعاتی دیگر با شما خواهیم بود.
                        </div>
                        --}}
                        @component('layouts.components.messages') @endcomponent

                        <form method="POST" action="{{ route('login') }}" id="{{ $captcha_form_id }}">
                            @csrf

                            <div class="form-group row">
                                <label for="email" class="col-sm-4 col-form-label"><strong>@lang('Email') <span class="text-danger">*</span></strong></label>

                                <div class="col-md-8">
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                           name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>@lang($message)</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="password" class="col-md-4 col-form-label"><strong>@lang('Password') <span
                                                class="text-danger">*</span></strong></label>

                                <div class="col-md-8">
                                    <input id="password" type="password"
                                           class="form-control @error('password') is-invalid @enderror" name="password" required
                                           autocomplete="current-password">

                                    @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>@lang($message)</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-md-6 offset-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember"
                                               id="remember" {{ old('remember') ? 'checked' : '' }}>

                                        <label class="form-check-label" for="remember">
                                            {{ __('Remember Me') }}
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <div class="col-md-8 offset-md-4">

                                    @if (\App\Models\Setting::get('recaptcha.status') == 1)
                                        <button data-sitekey="{{ \App\Models\Setting::get('recaptcha.sitekey') }}" data-callback="onSubmit{{ $captcha_form_id }}"
                                                data-badge="inline" class="g-recaptcha btn btn-info">@lang('Login')</button>
                                    @else
                                        <button class="btn btn-info">@lang('Login')</button>
                                    @endif

                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        @lang('Forgot Your Password?')
                                    </a>
                                </div>
                            </div>

                        </form>
                        <hr/>

                        <div>
                            @lang('Don\'t have an account?')
                            <a href="{{ route('register') }}">@lang('Create it.')</a>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
