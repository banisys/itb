@extends('layouts.back')

@section('content')
    <h1>@lang('Category Prices Meta')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\UrlMeta')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.category-prices-url-metas.create') }}">@lang('Add new meta')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-url-meta-category-prices-list
                    :init-data="{{ json_encode($urlmetas) }}"
                    :all-categories="{{ $allcategories }}"
                    :all-subcategories="{{ $allsubcategories }}"
                    :user="{{ $user }}">
            </admin-url-meta-category-prices-list>
        </div>
    </div>
@endsection
