@extends('layouts.back')

@section('content')
    <h1>@lang('Product Bot Readers')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\ProductBotReader')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.product-bot-readers.create') }}">@lang('Add new Product Bot Reader')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-product-bot-reader-list
                    :init-data="{{ json_encode($productbotreaders) }}"
                    :user="{{ $user }}">
            </admin-product-bot-reader-list>
        </div>
    </div>
@endsection
