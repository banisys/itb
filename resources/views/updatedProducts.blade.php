@extends('layouts.front')

@section('content')
    <div class="container-fluid">
        <h1 class="page-title">{{ $page->name }}</h1>

        <div class="row">
            @foreach ($products as $product)
                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="product-thumb pt-2 pb-3">
                        <a href="{{ $product->link }}" rel="{{ $product->robots === 'noindex, follow' ? 'nofollow' : '' }}">
                            <img src="{{ $product->image ? $product->image->url['small'] : '' }}"
                                 alt="{{ $product->image ? ($product->image->alt ? $product->image->alt : $product->name) : '' }}"
                                 title="{{ $product->image ? ($product->image->title ? $product->image->title : $product->title) : '' }}" width="164" height="150"
                                 class="thumb">
                            <div class="caption">{{ $product->name }}</div>
                            <div class="prices">
                                <div class="max"><i class="fa fa-caret-up text-danger"></i>
                                    <span class="val">{{ $product->maxPrice ? number_format($product->maxPrice->amount) : __('Out of stock') }}</span>
                                    <span class="cur">تومان</span>
                                </div>
                                <div class="min">
                                    <i class="fa fa-caret-down text-success"></i>
                                    <span class="val">{{ $product->minPrice ? number_format($product->minPrice->amount) : __('Out of stock') }}</span>
                                    <span class="cur">تومان</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <hr />

        {{ $products->links('pagination::bootstrap-4') }}
    </div>
@endsection
