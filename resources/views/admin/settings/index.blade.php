@extends('layouts.back')

@section('content')
    <h1>@lang('Settings')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\Setting')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.settings.create') }}">افزودن</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-setting-list
                    :data="{{ json_encode($settings) }}"
                    :user="{{ $user }}">
            </admin-setting-list>
        </div>
    </div>
@endsection
