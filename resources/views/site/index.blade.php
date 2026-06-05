@extends('layouts.front')

@section('content')
    <div class="updated-products">
        @foreach ($sellers as $seller)

            <div class="box {{ ($loop->index < $loop->count - 1) ? 'mb-4' : '' }}">
                <h3><a href="{{ route('site.seller', ['seller_alias' => $seller->alias]) }}">{{ $seller->store_name }}</a></h3>
                <div style="height:239px;">
                    <my-carousel
                            :images="{{ json_encode($seller->products) }}"
                            with-caption
                            with-prices
                    >
                    </my-carousel>
                </div>
            </div>

        @endforeach
    </div>

@endsection
