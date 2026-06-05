@extends('layouts.amp')

@section('content')

    <h1>{{ $page->title }}</h1>
    @foreach($guaranty_prices_categories as $cat)
        @foreach ($cat->brands as $brand)
            <h3>
                <a href="{{ route('site.category.brand.products.amp', ['category_id' => $cat->id, 'brand_id' => $brand->id]) }}">
                    {{ $cat->name }} {{ $brand->page_title }}
                </a>
            </h3>
            <div class="box">
                @component('site.guaranty.components.amp.prices', ['products' => $brand->products])
                @endcomponent
            </div>
        @endforeach
    @endforeach

    {{-- bottom-buttons --}}
    <div id="bottom-buttons">
        <a href="{{ route('site.guaranty.prices.pdf', ['guaranty_alias' => $guaranty->alias]) }}"
           style="max-width: 45px;">
            <i class="it it-printer"></i>
            <span>@lang('Print')</span>
        </a>
    </div>
    {{-- bottom-buttons --}}

@endsection
