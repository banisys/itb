@extends('layouts.front')

@section('content')
    نمایش همه آگهی ها
    @if(count($ads))
        <a href="{{ route('ads.show', ['id' => $ads[0]->hashid, 'slug' => $ads[0]->slug]) }}">
            {{ $ads[0]->title }}
        </a>
    @endif
@endsection
