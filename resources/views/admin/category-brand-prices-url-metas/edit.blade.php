@extends('layouts.back')

@section('content')
    <h1>@lang('Edit meta')</h1>

    <form method="post" action="{{ route('admin.category-brand-prices-url-metas.update', $urlmeta->id) }}">
        @csrf
        @method('PATCH')

        <div class="card">
            <h5 class="card-header">{{ $urlmeta->url }} <a href="{{ $urlmeta->url }}" target="_blank"><i class="fa fa-external-link"></i></a></h5>
            <div class="card-body">
                @include('admin.category-brand-prices-url-metas.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\UrlMeta'])
                    {{ route('admin.category-brand-prices-url-metas.index') }}
                @endcomponent
            </div>
        </div>
    </form>
@endsection


