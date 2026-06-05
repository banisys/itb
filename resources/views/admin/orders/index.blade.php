@extends('layouts.back')

@section('content')
    <h1>@lang('Orders')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        {{--
        @can('create', 'App\Models\Order')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.orders.create') }}">@lang('Add new order')</a>
            </div>
        @endcan
        --}}
        <div class="card-body">
            <admin-order-list
                    :data="{{ json_encode($orders) }}"
                    :user="{{ $user }}">
            </admin-order-list>
        </div>
    </div>
@endsection
