@extends('layouts.back')

@section('content')
    <nav aria-label="breadcrumb">
        <h1>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">@lang('Banner Services')</li>
                <li class="breadcrumb-item"><a href="{{ $store->seller->link }}" target="_blank">{{ $store->seller->store_name }}</a></li>
            </ol>
        </h1>
    </nav>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\BannerService')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.banner-services.create') }}">@lang('Add new banner service')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-banner-service-list
                    :user="{{ $user }}">
            </admin-banner-service-list>
        </div>
    </div>
@endsection
