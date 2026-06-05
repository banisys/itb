@extends('layouts.error')

@section('content')

        <h2 class="mb-5">504 - در حال بروزرسانی سایت هستیم!</h2>

        {{ \App\Models\Setting::get('lock.dashboard.message', null) }}
        <div class="alert alert-info mt-3">
            بزودی با شما خواهیم بود. شما همچنان می توانید از بخش های خارج از داشبورد استفاده کنید.!
        </div>
        <div class="text-center">
            <a href="{{ URL::to('/') }}" class="btn btn-primary btn-lg">صفحه اصلی سایت</a>
        </div>

@endsection
