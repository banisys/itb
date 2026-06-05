@extends('layouts.back')

@section('content')
    <h1>@lang('Seller Bank Services')</h1>
    @component('layouts.components.messages') @endcomponent
    <div class="card">
        <div class="card-body">
            <admin-seller-bank-service-list
                    :data="{{ json_encode($banks) }}"
                    :user="{{ $user }}">
            </admin-seller-bank-service-list>
        </div>
    </div>
@endsection
