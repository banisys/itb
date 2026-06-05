@extends('layouts.front')

@section('content')

    <div class="container-fluid" style="position: relative">
        <div class="row">
            <div class="col-xl-7 col-lg-7 col-md-7 col-sm-12 col-12">
                <h1 class="page-title" style="margin:0;border-bottom:0;">{{ $page->name }}</h1>

            </div>
            <div class="col-xl-5 col-lg-5 col-md-5 col-sm-12 col-12 text-right">
                {{-- <h2 class="">
                    <a href="{{ route('site.category.prices', ['category_id' => $category->id, 'category_alias' => $category->alias]) }}"
                       target="_blank" class="btn btn-info"><i
                                class="fa fa-th-list"></i> @lang('Price List') {{ $category->name }}</a>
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
                    api-url="{{ route('site.category.products', ['category_id' => $category->id]) }}"
            >
                <div class="mt-5">
                    @lang('MSG-category-bottom-description-page :category_link :category_price_list_link :category', ['category' => $category->name, 'category_link' => '<a href="' . $category->link . '">' . $category->name . '</a>', 'category_price_list_link' => '<a href="' . route('site.category.prices', ['category_id' => $category->id, 'category_alias' => $category->alias]) . '">' . 'لیست قیمت ' . $category->name . '</a>'])
                </div>
            </site-product-list>
        </div>


        @if ($meta && $meta->description_bottom)
            <div class="description-bottom mt-5">
                {!! $meta->description_bottom !!}
            </div>
        @endif

        @if ($category->faqs->count())
            <div id="faq">
                <h3 class="part-title" style="padding-top:30px;">@lang('FAQ About :category', ['category' => $category->name])</h3>
                <ol>
                    @foreach($category->faqs as $faq)
                        <li>
                            <p class="q">{{ $faq->question }}</p>
                            <p class="a">{!! $faq->answer !!}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        @endif

    </div>

@endsection



