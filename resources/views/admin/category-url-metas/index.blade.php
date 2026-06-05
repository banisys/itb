@extends('layouts.back')

@section('content')
    <h1>@lang('Categories Meta')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\UrlMeta')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.category-url-metas.create') }}">@lang('Add new meta')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-url-meta-category-list
                    :all-categories="{{ $allcategories }}"
                    :all-subcategories="{{ $allsubcategories }}"
                    :user="{{ $user }}">
            </admin-url-meta-category-list>
        </div>
    </div>
@endsection
