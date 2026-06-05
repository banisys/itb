@extends('layouts.back')

@section('content')
    <h1>@lang('Products Prices')</h1>

    @component('layouts.components.messages') @endcomponent

    @if (\App\Models\Setting::get('bot.status') == '0')
        <div class="alert alert-danger">
            @lang('Robots are disabled. check setting!')
            <a href="{{ route('admin.settings.index') }}">تنظیمات</a>
        </div>
    @endif

    <div class="alert alert-info">
        @lang('Only published prices with approved bot_url will be updated by bot')
    </div>

    <div class="card">
        <div class="card-body">
            <admin-price-list
                    :all-brands="{{ $allBrands }}"
                    :all-categories="{{ $allCategories }}"
                    :all-subcategories="{{ $allSubcategories }}"
                    :user="{{ $user }}"
            >
            </admin-price-list>
        </div>
    </div>
@endsection
