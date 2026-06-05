@extends('layouts.back')

@section('content')
    <h1>@lang('Product Assignment')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <admin-assignment-product-list
                    :all-brands="{{ $allbrands }}"
                    :all-categories="{{ $allcategories }}"
                    :all-subcategories="{{ $allsubcategories }}"
                    :all-admins="{{ $allOperators }}"
                    :user="{{ $user }}">
            </admin-assignment-product-list>
        </div>
    </div>
@endsection
