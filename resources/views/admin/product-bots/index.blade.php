@extends('layouts.back')

@section('content')
    <h1>@lang('Product Bots')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\ProductBot')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.product-bots.create') }}">@lang('Add new product bot')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-product-Bot-list
                    :init-data="{{ json_encode($productbots) }}"
                    :user="{{ $user }}">
            </admin-product-Bot-list>
        </div>
    </div>
@endsection
