@extends('layouts.front')

@section('content')

    <a href="{{ route('seller.index') }}" class="btn btn-info float-left mr-2" title="@lang('Return to dashboard')">
        <i class="fa fa-arrow-right"></i>
    </a>

    <h1 class="user-panel-title">
        <i class="fa fa-exclamation-triangle"></i> لیست کالاهای معلق
    </h1>

    <hr/>

    <div class="alert alert-info">
        <ul>
            {{--
            <li><a href="{{ route('seller.violations.index') }}/#num-1"><b>مرتبه اول:</b></a>
                کالاهایی که برای مرتبه اول گزارش شده اند، به حالت غیرفعال در می آید.</li>
            --}}
            <li><a href="{{ route('seller.violations.index') }}/#num-1"><b>مرتبه اول:</b></a>
                کالاهایی که برای مرتبه اول گزارش شده اند، به مدت
                <b>{{ \App\Models\Setting::get('prices.violation.x', 1) }}</b>
                روز معلق شده و تا پایان زمان تعلیق، امکان حذف، ویرایش یا بروزرسانی آنها وجود ندارد.</li>
            <li><a href="{{ route('seller.violations.index') }}/#num-2"><b>مرتبه دوم:</b></a>
                کالاهایی که برای مرتبه دوم گزارش شده اند، به مدت
                <b>{{ \App\Models\Setting::get('prices.violation.y', 7) }}</b>
                روز معلق شده و دیگر امکان حذف آنها نیست و تا پایان زمان تعلیق، امکان ویرایش یا بروزرسانی آنها نیز وجود ندارد.</li>
            <li><a href="{{ route('seller.violations.index') }}/#num-3"><b>مرتبه سوم:</b></a>
                کالاهایی که برای مرتبه سوم گزارش شده اند، برای
                <b>همیشه</b>
                معلق شده و دیگر امکان حذف، ویرایش یا بروزرسانی آنها وجود نخواهد داشت.</li>
            <li><b>نکته:</b>
                بعد از پایان زمان تعلیق، کالا از تعلیق خارج شده ولی بصورت غیر فعال است که در این مرحله می توانید قیمت را با کلیک روی دکمه
                <span class="btn btn-sm btn-primary"><i class="fa fa-pencil"></i></span>
                 و یا از طریق
                <a href="{{ route('seller.prices.index') }}" target="_blank"><b>داشبورد -> لیست قیمت</b> <i class="fa fa-external-link"></i></a>
                ویرایش، حذف یا بروزرسانی کرده و دوباره فعال کنید.</li>
        </ul>
    </div>

    @component('layouts.components.messages') @endcomponent


    <div class="card shadow-lg">
        <div class="card-body">
            <div class="row">

                @if ($user->countOfViolations(1))
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-3" id="num-1">
                        <div class="box mb-4 p-4">
                            <h2 class="mb-3">
                                @lang('Violations number 1')
                            </h2>
                            <div class="mb-3 alert alert-info">
                                @lang('Violations number 1 description')
                            </div>
                            <seller-violation-list class="container" :num="1"></seller-violation-list>
                        </div>
                    </div>
                @endif

                @if ($user->countOfViolations(2))
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-3" id="num-2">
                        <div class="box mb-4 p-4">
                            <h2 class="mb-3">
                                @lang('Violations number 2')
                            </h2>
                            <div class="mb-3 alert alert-info">
                                @lang('Violations number 2 description')
                            </div>
                            <seller-violation-list class="container" :num="2"></seller-violation-list>
                        </div>
                    </div>
                @endif

                @if ($user->countOfViolations(3))
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-3" id="num-3">
                        <div class="box mb-4 p-4">
                            <h2 class="mb-3">
                                @lang('Violations number 3')
                            </h2>
                            <div class="mb-3 alert alert-info">
                                @lang('Violations number 3 description')
                            </div>
                            <seller-violation-list class="container" :num="3"></seller-violation-list>
                        </div>
                    </div>
                @endif

                @if ($user->countOfViolations(4))
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-3" id="num-4">
                        <div class="box mb-4 p-4">
                            <h2 class="mb-3">
                                @lang('Violations number 4')
                            </h2>
                            <div class="mb-3 alert alert-info">
                                @lang('Violations number 4 description')
                            </div>
                            <seller-violation-list class="container" :num="4"></seller-violation-list>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>

@endsection
