@extends('layouts.back')

@section('content')
    <h1>@lang('Robots')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            @if (\App\Models\Setting::get('bot.status') == '0')
                <div class="alert alert-danger">
                    @lang('Robots are disabled. check setting!')
                    <a href="{{ route('admin.settings.index') }}">تنظیمات</a>
                </div>
            @endif
            <admin-bot-list
                    :user="{{ $user }}">
            </admin-bot-list>
        </div>
    </div>
@endsection
