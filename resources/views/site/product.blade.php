@extends('layouts.front')

@php
    //dd($product);
    //$has_image_description_part = (isset($product) && ($product->id < 63287 ));
@endphp

@section('content')
    <div class="container-fluid">

        <div id="product-details" class="part">
            <div class="row">
                <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12">
                    <h1 class="product-name">
                        {{ $product->name }}
                        <span class="product-title">{{ $product->title }}</span>
                    </h1>
                    <div class="row product-directory">
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">@lang('Brand'):
                            <a href="{{ route('site.category.brand.products', ['category_id' => $category->id, 'brand_id' => $brand->id]) }}">{{ $brand->name }}</a>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">@lang('Category'):
                            <a href="{{ route('site.category.products', ['category_id' => $category->id]) }}">{{ $category->name }}</a>
                        </div>
                    </div>
                    <div class="row product-price">
                        <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12 col-12">
                            <i class="fa fa-caret-up text-danger"></i> @lang('Max. Sell Price'):
                        </div>
                        <div class="col-xl-7 col-lg-6 col-md-6 col-sm-12 col-12 text-danger">
                            @if ($prices['high_price'])
                                <span class="val">{{ number_format($prices['high_price']->amount) }}</span>
                                <span class="cur">@lang('Rial')</span>
                            @else
                                <span class="val">@lang('Not Exists')</span>
                                <span class="cur"></span>
                            @endif
                        </div>
                        {{--
                        <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12 col-12">
                            <i class="fa fa-minus"></i> @lang('Avg. Sell Price'):
                        </div>
                        <div class="col-xl-7 col-lg-6 col-md-6 col-sm-12 col-12">
                            @if ($prices['price_avg'])
                                <span class="val">{{ number_format($prices['price_avg']) }}</span>
                                <span class="cur">@lang('Rial')</span>
                            @else
                                <span class="val">@lang('Not Exists')</span>
                                <span class="cur"></span>
                            @endif
                        </div>
                        --}}
                        <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12 col-12">
                            <i class="fa fa-caret-down text-success"></i> @lang('Min. Sell Price'):
                        </div>
                        <div class="col-xl-7 col-lg-6 col-md-6 col-sm-12 col-12 text-success">
                            @if ($prices['low_price'])
                                <span class="val">{{ number_format($prices['low_price']->amount) }}</span>
                                <span class="cur">@lang('Rial')</span>
                            @else
                                <span class="val">@lang('Not Exists')</span>
                                <span class="cur"></span>
                            @endif
                        </div>
                        <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12 col-12">
                            <a href="#" @click.prevent="$root.scrollTo('#product-prices')" style="max-width:100%;"
                               class="btn btn-info text-truncate">
                                <i class="fa fa-th-list"></i>
                                @lang('Table of sellers')
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12" id="product-images">

                    <div style="height:396px;">
                        <my-image-box :images="{{ $images }}" title="{{ $product->name }}"></my-image-box>
                    </div>

                    {{--
                    @if ($product->id < 63287)
                    <p class="text-center">
                        <a href="{{ route('site.product.images', ['product_id' => $product->id]) }}"
                           style="max-width:100%;"
                           class="btn btn-info btn-sm text-white text-truncate"><i
                                    class="fa fa-image"></i> @lang('Images') {{ $product->name }}</a></p>
                    @endif
                    --}}
                </div>
            </div>
        </div>

        <div id="product-prices" class="part">
            @if ($canSellerEditPrice === true)
                @if ($sellerPrice)
                    <a href="#" class="btn btn-success" id="btn-seller-edit-price"
                       @click.prevent="sellerEditPrice({{ $product }}, {{ $sellerPrice->id }}, {{ $sellerPrice->amount }})">@lang('Edit Price')</a>
                @else
                    <a href="#" class="btn btn-success" id="btn-seller-edit-price"
                       @click.prevent="sellerEditPrice({{ $product }})">@lang('Pricing')</a>
                @endif
            @endif

            @php
                $tabs = [
                    ['name' => 'prices', 'label' => __('Sell Price'), 'icon' => 'fa fa-th-list', 'active' => true],
                    ['name' => 'details', 'label' => __('Technical Details'), 'icon' => 'fa fa-list-alt', 'link' => '#product-info'],
                    ['name' => 'comments', 'label' => __('Users Comments'), 'link' => '#product-comments', 'icon' => 'fa fa-commenting'],
                    //['name' => 'email', 'label' => __('Send to Friends'), 'icon' => 'fa fa-telegram'],
                    ['name' => 'methods', 'label' => __('Buy Methods'), 'icon' => 'fa fa-shopping-basket'],
                ];

                if ($product->faqs->count()) {
                    $tabs[] = ['name' => 'faq', 'label' => __('FAQ'), 'icon' => 'fa fa-question-circle', 'link' => '#faq'];
                }
            @endphp

                @component('layouts.components.tab', [
                    'tabs' => $tabs
                ])

                    @slot('prices')

                        @component('layouts.components.product.prices', ['product' => $product, 'prices' => $prices, 'user' => $user])
                        @endcomponent


                        {{--
                        <p class="text-center"><a style="max-width:100%;"
                                                  href="{{ route('site.product.prices', ['product_id' => $product->id, 'product_alias' => $product->alias]) }}"
                                                  class="btn btn-info text-white text-truncate"><i class="fa fa-th-list"></i>
                                @lang('Price List') {{ $product->name }}</a></p>
                        --}}


                    @endslot

                    @slot('details')

                    @endslot

                    @slot('comments')

                    @endslot

                    @slot('methods')
                        @lang('MSG-buy-methods')
                    @endslot

                @endcomponent
        </div>


        <div id="product-info" class="part">
            <h3 class="part-title"><i class="fa fa-list-alt"></i>
                @lang('Technical Details') {{ $product->name }}</h3>
            {!! $product->description !!}

            @if ($category->id === 85)
                {{-- <h3 class="text-center">
                    <a href="{{ route('site.category.brand.prices',
                                ['category_id' => $product->category_id, 'brand_id' => $product->brand_id,
                                'categorybrand_aliases' => $category->alias . $brand->alias]) }}" target="_blank">
                        قیمت {{ $product->category->name }} {{ $product->brand->page_title }}
                    </a>
                </h3> --}}
            @elseif(in_array($category->id, [42, 43, 44, 45, 46, 47, 48, 49, 51, 64, 65, 66, 67, 71,
                84, 94, 97, 98, 99, 101, 102, 103, 104, 105, 106, 107, 124,
                129, 131, 132, 133,
                134, 135,
                136, 138, 145, 148, 187, 189, 198, 200, 203, 204, 207, 208, 209,
                217, 236, 247, 260, 261, 265, 266, 272, 275, 276, 277, 308, 318, 323, 324, 325, 326, 327, 330, 336, 338, 339, 357, 359,
                369, 372, 374, 375, 379,
                388, 389, 390, 392, 393, 397, 403]))
                <h3 class="text-center">
                    <a href="{{ route('site.category.brand.products',
                                    ['category_id' => $product->category_id, 'brand_id' => $product->brand_id]) }}" target="_blank">
                        قیمت {{ $product->category->name }} {{ $product->brand->page_title }}
                    </a>
                </h3>
            @endif

            <dl class="row cfields mt-4">
                @foreach ($cfields as $cfield)
                    <dt class="col-xl-3 col-lg-4 col-md-12 col-sm-12 col-12">{{ $cfield->label }}</dt>
                    <dd class="col-xl-9 col-lg-8 col-md-12 col-sm-12 col-12">{{ $cfield->pivot->value }}</dd>
                @endforeach
            </dl>

            @if ($product->faqs->count())
                <div id="faq">
                    <h3 class="part-title" style="padding-top:30px;">@lang('FAQ About :product', ['product' => $product->name])</h3>
                    <ol>
                        @foreach($product->faqs as $faq)
                            <li>
                                <p class="q">{{ $faq->question }}</p>
                                <p class="a">{!! $faq->answer !!}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif

            <p class="text-center">
                {{-- <a href="{{ route('site.category.brand.prices',
                        ['category_id' => $product->category_id, 'brand_id' => $product->brand_id, 'categorybrand_aliases' => $category->alias . $brand->alias]) }}"
                                      style="max-width:100%;" class="btn btn-lg btn-info text-white text-truncate" target="_blank"><i
                        class="fa fa-th-list"></i>
                    @lang('Price List') {{ $product->category->name }} {{ $product->brand->name }}
                </a> --}}
            </p>

        </div>

        {{-- Products carousel --}}
        @component('layouts.components.carousel.products', ['products' => $similars, 'id' => 'product-similars',
            'class' => 'part', 'title' => __('Similars Products')])
        @endcomponent


        {{-- Articles carousel --}}
        @component('layouts.components.carousel.articles', [
            'class' => 'part long-caption',
            'id' => 'related-articles',
            'title' => __('Related Articles'),
            'articles' => isset($articles) ? $articles : [],
            'tag_category' => $product->category->name,
            'tag_parent_category' => $product->category->parent->name,
            'url' => route('site.json.articles')])
        @endcomponent


        {{-- Comments --}}
        @component('layouts.components.product.comments', ['product' => $product, 'comments' => $comments, 'user' => $user, 'captcha_form_id' => $captcha_form_id])
        @endcomponent
    </div>

@endsection
