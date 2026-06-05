@extends('layouts.error')

@section('content')
    <h1>403 - محدودیت دسترسی!</h1>
    <hr />
    <div class="alert alert-danger mt-5 mb-5">شما دسترسی لازم برای بازدید از این صفحه را ندارید! ممکن است حساب کاربری شما توسط مدیر سایت محدود شده باشد.</div>
    <div class="text-center">
        <a href="{{ URL::to('/') }}" class="btn btn-info btn-lg">@lang('Return to home page')</a>
    </div>
@endsection
