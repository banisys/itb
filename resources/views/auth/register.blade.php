@extends('layouts.front')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Register at IT Bazar') }}</div>

                    <div class="card-body">

                        <div class="row text-center">
                            <div class="col-lg-6">
                                <a href="{{ route('site.user.create') }}" class="btn btn-lg btn-info">@lang('I am an user')</a>
                            </div>
                            <div class="col-lg-6">
                                <a href="{{ route('site.seller.create') }}" class="btn btn-lg btn-info">@lang('I am a seller')</a>
                            </div>
                        </div>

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
