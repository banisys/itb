@extends('layouts.back')

@section('content')
    <h1>@lang('Products')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        @can('create', 'App\Product')
            <div class="card-header">
                <a class="btn btn-primary "
                   href="{{ route('admin.products.create') }}">@lang('Add new product')</a>
                <a class="btn btn-info"
                   href="{{ route('admin.products.create-by-bot') }}">@lang('Add new product by bot')</a>
                {{--<a class="btn btn-warning"
                   href="{{ route('admin.products.import-from-csv') }}">@lang('Import from CSV')</a>--}}
            </div>
        @endcan
        <div class="card-body">
            <admin-product-list
                :user="{{ $user }}"
                :allbrands="{{ $allbrands }}"
                :allcategories="{{ $allcategories }}"
                :allsubcategories="{{ $allsubcategories }}"
                :all-admins="{{ $alloperators }}"
            >
            </admin-product-list>
        </div>
    </div>
@endsection
