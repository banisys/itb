{{--
@extends('layouts.front')

@section('content')
    <h1 class="page-title">{{ $page->title }}</h1>

    @if ($prices->count() === 0)
        <div class="alert alert-info">@lang('MSG-product-no-prices :product', ['product' => $product->name])</div>
    @else
        <div class="alert alert-info">@lang('MSG-product-prices', ['safe_buy_link ' => '<a href="https://www.itbazar.com/mag/%D8%B1%D8%A7%D9%87%D9%86%D9%85%D8%A7%DB%8C-%D8%AE%D8%B1%DB%8C%D8%AF-%D8%A7%DB%8C%D9%86%D8%AA%D8%B1%D9%86%D8%AA%DB%8C-%D8%A7%D9%85%D9%86/" target="_blank">' . __('Safety Buy Help') . '</a> '])</div>

        @component('layouts.components.product.prices.table', ['prices' => $prices, 'user' => $user, 'type' => 'offline'])
        @endcomponent
    @endif


    <p class="text-center text-truncate">
        <a href="{{ route('site.product', ['product_id' => $product->id]) }}"
           class="btn btn-info">{{ $product->name }}</a>
    </p>

    {{--
        @if ($prices->count() === 0)
            {{-- Products carousel --
            @component('layouts.components.carousel.products', ['products' => $similars,
                'id' => 'product-similars',
                'class' => 'part', 'title' => __('Similars Products')])
            @endcomponent


            {{-- Articles carousel --
            @component('layouts.components.carousel.articles', [
                'id' => 'product-articles',
                'class' => 'part long-caption',
                'title' => __('Related Articles'),
                'articles' => isset($articles) ? $articles : [],
                'tag_category' => $product->category->name,
                'tag_parent_category' => $product->category->parent->name,
                'url' => route('site.json.articles')])
            @endcomponent


            {{-- Products carousel --
            @component('layouts.components.carousel.products', ['products' => $news, 'id' => 'product-news',
                'class' => 'part', 'title' => __('Newest Products')])
            @endcomponent
        @endif

    @endsection--}}
