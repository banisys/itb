@extends('layouts.back')

@section('content')
    <h1>@lang('Category Brand Prices Meta')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\UrlMeta')
            <div class="card-header">
                <a class="btn btn-primary float-left"
                   href="{{ route('admin.category-brand-prices-url-metas.create') }}">@lang('Add new meta')</a>
            </div>
        @endcan
        <div class="card-body">
            <admin-url-meta-category-brand-prices-list
                    :init-data="{{ json_encode($urlmetas) }}"
                    :all-categories="{{ $allcategories }}"
                    :all-subcategories="{{ $allsubcategories }}"
                    :all-brands="{{ $allbrands }}"
                    :user="{{ $user }}">
            </admin-url-meta-category-brand-prices-list>
        </div>
    </div>
@endsection
