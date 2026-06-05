@extends('layouts.back')

@section('content')
    <h1>@lang('Add new meta')</h1>

    <form method="post" action="{{ route('admin.category-prices-url-metas.store') }}">
        @csrf

        <div class="card">
            <div class="card-body">
                @include('admin.category-prices-url-metas.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\UrlMeta'])
                    {{ route('admin.category-prices-url-metas.index') }}
                @endcomponent
            </div>
        </div>
    </form>
@endsection