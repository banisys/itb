@extends('layouts.simple')
@section('content')
    <div class="container h-100">
        <div class="row h-100">
            <div class="col-xx-6 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12 d-flex justify-content-center align-items-center">
                <div class="p-4">
                    <a title="itbazar"  href="https://www.itbazar.com">
                        <img width="288" height="162" src="{{asset('images/itbazar-logo-flat.png')}}" alt="آی تی بازار"
                             title="آی تی بازار"/>
                    </a>
                </div>
            </div>
            <div class="ol-xx-6 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12 d-flex justify-content-center align-items-center">
                <div class="otp-box bg-white" style="min-height: 355px">
                    <h1 class="otp-title text-center">ورود یا عضویت</h1>
                    <otp-authentication/>
                </div>
            </div>
        </div>
    </div>
@endsection