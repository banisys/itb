@extends('layouts.back')

@section('content')
    <h1>@lang('Banners')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\Models\Banner')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.banners.create') }}">@lang('Add new banner')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-banner-list
                    :data="{{ json_encode($banners) }}"
                    :user="{{ $user }}">
            </admin-banner-list>
        </div>
    </div>
@endsection
