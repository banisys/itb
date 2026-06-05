@extends('layouts.back')

@section('content')
    <h1>ساخت کالا</h1>

    <admin-sb-product-edit
            :all-categories="{{ json_encode($allCategories) }}"
            :all-subcategories="{{ json_encode($allSubcategories) }}"
            :all-brands="{{ json_encode($allBrands) }}"
            sb-product-id="{{ $sbProductId }}"
            :user="{{ $user }}">
    </admin-sb-product-edit>
@endsection


