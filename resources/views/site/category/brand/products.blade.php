@extends('layouts.front')

@section('content')
    <div class="container-fluid" style="position: relative">
        <div class="row">
            <div class="col-xl-7 col-lg-7 col-md-7 col-sm-12 col-12">
                <h1 class="page-title" style="margin:0;border-bottom:0;">{{ $page->name }}</h1>
            </div>
            <div class="col-xl-5 col-lg-5 col-md-5 col-sm-12 col-12 text-right">
                {{-- <h2 class="">
                    <a href="{{ route('site.category.brand.prices', ['category_id' => $category->id, 'brand_id' => $brand->id, 'categorybrand_aliases' => $category->alias . $brand->alias]) }}"
                       target="_blank" class="btn btn-info"><i
                                class="fa fa-th-list"></i> @lang('Price List') {{ $category->name }} {{ $brand->name }}
                    </a>
                </h2> --}}
            </div>
        </div>


        @if ($meta && $meta->description_top)
            <div class="description-top mb-5">
                {!! $meta->description_top !!}
            </div>
        @endif


        <div>
            <site-product-list
                    :category="{{ $category }}"
                    show-bottom-brands
                    :search="false"
                    :allbrands="{{ json_encode($brands) }}"
                    :init-data="{{ json_encode($products) }}"
                    api-url="{{ route('site.category.brand.products', ['category_id' => $category->id, 'brand_id' => $brand->id]) }}"
            >
                <div class="mt-5">
                    @lang('MSG-category-brand-bottom-description-page :category_brand_link :category_brand_price_list_link :category', ['category_brand_price_list_link' => '<a href="' . route('site.category.brand.prices', ['category_id' => $category->id, 'brand_id' => $brand->id, 'categorybrand_aliases' => $category->alias . $brand->alias]) . '">' . 'لیست قیمت ' . $category->name . ' ' . $brand->page_title . '</a>', 'category_brand_link' => '<a href="' . route('site.category.brand.products', ['category_id' => $category->id, 'brand_id' => $brand->id]) . '">' . $category->name . ' ' . $brand->page_title . '</a>', 'category' => $category->name])
                </div>
            </site-product-list>
        </div>


        @if ($meta && $meta->description_bottom)
            <div class="description-bottom mt-5">
                {!! $meta->description_bottom !!}
            </div>
        @endif

    </div>
@endsection
