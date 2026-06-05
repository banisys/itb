@extends('layouts.front')

@section('content')
    <div class="search-container num-fa">
        {{--
           <div class="search-breadcrumb">
                 @component('layouts.components.breadcrumb', ['items' => $breadcrumb])@endcomponent
           </div>
         --}}
        {{--        <site-search--}}
        {{--                :launching_filters="{{$filters}}"--}}
        {{--                :launching_results="{{$results}}"--}}
        {{--        ></site-search>--}}
        <site-search></site-search>
    </div>
@endsection