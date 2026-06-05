@extends('layouts.back')

@section('content')
    <h1>@lang('Link Categories')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\LinkCategory')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.link-categories.create') }}">@lang('Add new link category')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-link-category-list
                    :init-data="{{ json_encode($linkcategories) }}"
                    :user="{{ $user }}">
            </admin-link-category-list>
        </div>
    </div>
@endsection
