@extends('layouts.back')

@section('content')
    <h1>@lang('Product Completing')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <admin-complete-product-list
                    :all-brands="{{ $allbrands }}"
                    :all-categories="{{ $allcategories }}"
                    :all-subcategories="{{ $allsubcategories }}"
                    :user="{{ $user }}">
            </admin-complete-product-list>
        </div>
    </div>
@endsection
