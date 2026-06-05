@extends('layouts.front')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card card-default">
                    <div class="card-header">@lang('Reset Password')</div>

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success">
                                {{ session('status') }}
                            </div>
                        @endif

                        @component('layouts.components.messages') @endcomponent

                        <form method="POST" action="{{ route('password.email') }}" id="{{ $captcha_form_id }}">
                            @csrf

                            <div class="form-group row">
                                <label for="email" class="col-md-4 col-form-label"><strong>@lang('E-Mail Address') <span class="text-danger">*</span></strong></label>

                                <div class="col-md-8">
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <div class="col-md-8 offset-md-4">

                                    @if (\App\Models\Setting::get('recaptcha.status') == 1)
                                        <button data-sitekey="{{ \App\Models\Setting::get('recaptcha.sitekey') }}" data-callback="onSubmit{{ $captcha_form_id }}"
                                                data-badge="inline" class="g-recaptcha btn btn-info">@lang('Send Password Reset Link')</button>
                                    @else
                                        <button type="submit" class="btn btn-info">@lang('Send Password Reset Link')</button>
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
