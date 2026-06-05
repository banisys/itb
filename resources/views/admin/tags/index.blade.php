@extends('layouts.back')

@section('content')
    <h1>@lang('Tags')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\Models\Tag')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.tags.create') }}">@lang('Add new tag')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-tag-list
                    :data="{{ json_encode($tags) }}"
                    :user="{{ $user }}">
            </admin-tag-list>
        </div>
    </div>
@endsection
