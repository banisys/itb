@extends('layouts.back')

@section('content')
    <h1>@lang('Sellers')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <admin-seller-list
                    :all-sales-experts="{{ $allSalesExperts }}"
                    :allstates="{{ $allstates }}"
                    :allcities="{{ $allcities }}"
                    :user="{{ $user }}">
            </admin-seller-list>
        </div>
    </div>
@endsection
