@extends('layouts.back')

@section('content')
    <h1>@lang('Cache')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-header">
            @can('delete', 'App\CacheFull')
                <a class="btn btn-primary"
                   href="{{ route('admin.cachekeys.delete-full') }}">@lang('Full Cache Clear')</a>
            @endcan
            @can('delete', 'App\CacheModule')
                <a class="btn btn-danger"
                   href="{{ route('admin.cachekeys.delete-modules') }}">@lang('Modules Cache Clear')</a>
            @endcan
            @can('delete', 'App\CachePage')
                <a class="btn btn-warning"
                   href="{{ route('admin.cachekeys.delete-pages') }}">@lang('Pages Cache Clear')</a>
            @endcan
            @can('delete', 'App\CacheSitemap')
                <a class="btn btn-info"
                   href="{{ route('admin.cachekeys.delete-sitemaps') }}">@lang('Sitemaps Cache Clear')</a>
            @endcan
        </div>
        <div class="card-body">
            <admin-cachekey-list
                    :data="{{ json_encode($cachekeys) }}"
                    :pages="{{ $pages }}"
                    :user="{{ $user }}">
            </admin-cachekey-list>
        </div>
    </div>
@endsection
