@extends('layouts.back')

@section('content')
    <h1>@lang('Top Banners')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\TopBanner')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.top-banners.create') }}">@lang('Add New Top Banner')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-top-banner-list
                :user="{{ $user }}">
            </admin-top-banner-list>
        </div>
    </div>
@endsection
