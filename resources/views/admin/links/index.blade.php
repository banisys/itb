@extends('layouts.back')

@section('content')
    <h1>@lang('Links')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\Models\Link')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.links.create') }}">@lang('Add new link')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-link-list
                    :user="{{ $user }}"
                    :all-linkcategories="{{ json_encode($alllinkcategories) }}">
            </admin-link-list>
        </div>
    </div>
@endsection
