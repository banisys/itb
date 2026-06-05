@extends('layouts.back')

@section('content')
    <admin-sb-product-list
            :user="{{ $user }}"
            :all-brands="{{ $allBrands }}"
            :all-categories="{{ $allCategories }}"
            :all-subcategories="{{ $allSubcategories }}"
            :all-sb-categories="{{ $allSbCategories }}"
            :all-guaranties="{{ $allGuaranties }}">
    </admin-sb-product-list>
@endsection
