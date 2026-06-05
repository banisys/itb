@extends('layouts.back')

@section('content')
    <h1>@lang('Sellers Products')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="alert alert-danger">
        @lang('Use this view only when want to change status a seller product manually!')
    </div>

    <div class="card">

        <div class="card-body">
            <admin-seller-product-list
                    :all-brands="{{ $allBrands }}"
                    :all-categories="{{ $allCategories }}"
                    :all-subcategories="{{ $allSubcategories }}"
                    :all-admins="{{ $allOperators }}"
                    :user="{{ $user }}">
            </admin-seller-product-list>
        </div>
    </div>
@endsection
