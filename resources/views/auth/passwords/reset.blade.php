@extends('layouts.front')


@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card card-default">
                    <div class="card-header">@lang('Change Password')</div>

                    <div class="card-body">

                        @component('layouts.components.messages') @endcomponent

                        <form method="POST" action="{{ route('password.request') }}" id="{{ $captcha_form_id }}">
                            @csrf

                            <input type="hidden" name="token" value="{{ $token }}">

                            <div class="form-group row">
                                <label for="email" class="col-md-4 col-form-label"><strong>@lang('E-Mail Address') <span class="text-danger">*</span></strong></label>

                                <div class="col-md-8">
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>

                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="password" class="col-md-4 col-form-label"><strong>@lang('Password') <span class="text-danger">*</span></strong></label>

                                <div class="col-md-8">
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                    @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="password-confirm" class="col-md-4 col-form-label"><strong>@lang('Confirm Password') <span class="text-danger">*</span></strong></label>
                                <div class="col-md-8">
                                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <div class="col-md-8 offset-md-4">

                                    @if (\App\Models\Setting::get('recaptcha.status') == 1)
                                        <button data-sitekey="{{ \App\Models\Setting::get('recaptcha.sitekey') }}" data-callback="onSubmit{{ $captcha_form_id }}"
                                                data-badge="inline" class="g-recaptcha btn btn-info">@lang('Change Password')</button>
                                    @else
                                        <button class="btn btn-info">@lang('Change Password')</button>
                                    @endif

                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
