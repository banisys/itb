@extends('layouts.front')

@section('content')
    <site-ads-show :ad="{{ json_encode($ad) }}"
                   :report-route="{{ json_encode(route('ads.reports', ['id' => $ad['parent_id'] ?? $ad['id']])) }}">
    </site-ads-show>
    
    {{ $ad['title'] }}
    <br>
    هر موقع طرح رو شاهسوند داد، میریم برای select ستون ها و اینکه چه شکلی نشون بده!
    
@endsection
