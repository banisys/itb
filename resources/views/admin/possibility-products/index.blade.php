@extends('layouts.back')

@section('content')
    <h1>@lang('Product Possibility')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <admin-possibility-product-list
                    :all-brands="{{ $allBrands }}"
                    :all-categories="{{ $allCategories }}"
                    :all-subcategories="{{ $allSubcategories }}"
                    :user="{{ $user }}">
            </admin-possibility-product-list>
        </div>
    </div>
@endsection
