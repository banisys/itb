@extends('layouts.back')

@section('content')
    <h1>@lang('Add new Product Bot Reader')</h1>

    <form method="post" action="{{ route('admin.product-bot-readers.store') }}">
        @csrf

        <div class="card">
            <div class="card-body">
                @include('admin.product-bot-readers.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\ProductBotReader'])
                    {{ route('admin.product-bot-readers.index') }}
                @endcomponent
            </div>
        </div>
    </form>
@endsection