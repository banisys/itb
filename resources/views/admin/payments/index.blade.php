@extends('layouts.back')

@section('content')
    <h1>@lang('Payments')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\Payment')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.payments.create') }}">@lang('Add new payment')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-payment-list
                    :data="{{ json_encode($payments) }}"
                    :user="{{ $user }}">
            </admin-payment-list>
        </div>
    </div>
@endsection
