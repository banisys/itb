@extends('layouts.front')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card card-default">
                    <div class="card-header">@lang('Activate Account')</div>

                    <div class="card-body">

                        @component('layouts.components.messages') @endcomponent

                        <div class="alert alert-info">
                            @lang('Activation code emailed, please check your mail and spam folder!')
                        </div>

                        <form method="POST" action="{{ route('verify.email') }}">
                            @csrf

                            <div class="form-group row">
                                <label for="email" class="col-sm-4 col-form-label"><strong>@lang('Email') <span class="text-danger">*</span></strong></label>

                                <div class="col-md-8">
                                    <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}"
                                           name="email" value="{{ old('email') }}" required autofocus>

                                    @if ($errors->has('email'))
                                        <span class="invalid-feedback">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="activation_code" class="col-md-4 col-form-label"><strong>@lang('Activation Code') <span class="text-danger">*</span></strong></label>

                                <div class="col-md-8">
                                    <input id="activation_code" type="text"
                                           class="form-control{{ $errors->has('activation_code') ? ' is-invalid' : '' }}" name="activation_code" required>

                                    @if ($errors->has('activation_code'))
                                        <span class="invalid-feedback">
                                        <strong>{{ $errors->first('activation_code') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <div class="col-md-8 offset-md-4">

                                    <button type="submit" class="btn btn-info">@lang('Activate')</button>

                                </div>
                            </div>


                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
