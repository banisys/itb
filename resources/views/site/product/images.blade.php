@extends('layouts.front')

@section('content')
    <h1 class="page-title">{{ $page->name }}</h1>

    <div id="product-images">
        <my-image-box
                :images="{{ $images }}"
                title="{{ $product->name }}">
        </my-image-box>

        <div class="description">
            {!! $product->pics_description !!}
        </div>

        <p class="text-center text-truncate">
            <a href="{{ route('site.product', ['product_id' => $product->id]) }}"
               class="btn btn-info btn-lg">{{ $product->name }}</a></p>
    </div>
@endsection
