@extends('layouts.back')

@section('content')
    <h1>@lang('Product First Creating')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <admin-create-product-list
                    :all-brands="{{ $allbrands }}"
                    :all-categories="{{ $allcategories }}"
                    :all-subcategories="{{ $allsubcategories }}"
                    :user="{{ $user }}">
            </admin-create-product-list>
        </div>
    </div>
@endsection
