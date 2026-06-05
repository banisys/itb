@extends('layouts.simple')
@section('content')
    <div class="container h-100">
        <div class="row h-100">
            <div class="col-md-6 d-lg-flex d-none justify-content-center align-items-center">
                <a title="itbazar"  href="https://www.itbazar.com">
                    <img width="288" height="162" src="{{asset('images/itbazar-logo-flat.png')}}" alt="">
                </a>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12 d-flex justify-content-center align-items-center">
                <div class="otp-box bg-white" style="min-height: 355px">
                    <h1 class="otp-title text-center">ورود یا عضویت</h1>
                    <otp-authentication/>
                </div>
            </div>
        </div>
    </div>
@endsection
