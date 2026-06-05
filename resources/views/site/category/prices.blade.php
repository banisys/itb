@extends('layouts.front')

@section('content')
    <div class="container-fluid">
        <h1 class="page-title">
            {{ $page->name }}

            {{-- date --}}
            @if (isset($date))
                <span>{{ $date }}</span>
            @endif
        </h1>

        <div>
            @lang('MSG-category-prices-description-page :category :category_price_list :category_link :category_price_list_link',
             ['category' => $category->name, 'category_price_list' => 'لیست قیمت ' . $category->name, 'category_link' => '<a href="' . $category->link . '">' . $category->name . '</a>', 'category_price_list_link' => '<a href="' . route('site.category.prices', ['category_id' => $category->id, 'category_alias' => $category->alias]) . '">' . 'لیست قیمت ' . $category->name . '</a>'])
        </div>

        @if ($meta && $meta->description_top)
            <div class="description-top mb-5 mt-5">
                {!! $meta->description_top !!}
            </div>
        @endif

        <hr/>


        @component('layouts.components.category.prices.table', ['products' => $products])
        @endcomponent


        <div style="overflow:auto;">
            {{ $products->links('pagination::bootstrap-4') }}
        </div>

        <div>
            @lang('MSG-category-prices-bottom-description-page :category_price_list_link', ['category_price_list_link' => '<a href="' . route('site.category.prices', ['category_id' => $category->id, 'category_alias' => $category->alias]) . '">' . 'لیست قیمت ' . $category->name . '</a>'])
        </div>

        <div class="category-brands-list">
            <div class="row no-gutters">
                @foreach ($brands as $bra)
                    <div class="col-xl-1 col-lg-1 col-md-2 col-sm-3 col-4">
                        {{-- <a href="{{ route('site.category.brand.prices', ['category_id' => $category->id, 'brand_id' => $bra->id, 'categorybrand_aliases' => $category->alias . $bra->alias]) }}"
                           class="btn btn-sm btn-outline-secondary text-truncate">{{ $bra->page_title }}</a> --}}
                    </div>
                @endforeach
            </div>
        </div>

        @if (!$products->count())
            {{-- Products carousel --}}
            @component('layouts.components.carousel.products', ['products' => $similars,
                'id' => 'product-similars','class' => 'part', 'title' => __('Similars Products')])
            @endcomponent


            {{-- Articles carousel --}}
            @component('layouts.components.carousel.articles', [
                'id' => 'product-articles',
                'class' => 'part long-caption',
                'title' => __('Related Articles'),
                'articles' => isset($articles) ? $articles : [],
                'tag_category' => $category->name,
                'tag_parent_category' => $category->parent ? $category->parent->name : '',
                'url' => route('site.json.articles')])
            @endcomponent


            {{-- Products carousel --}}
            @component('layouts.components.carousel.products', ['products' => $news, 'id' => 'product-news',
                'class' => 'part', 'title' => __('Newest Products')])
            @endcomponent
        @endif


        @if ($meta && $meta->description_bottom)
            <div class="description-bottom mt-5">
                {!! $meta->description_bottom !!}
            </div>
        @endif
    </div>

@endsection
