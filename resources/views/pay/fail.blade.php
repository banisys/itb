@extends('layouts.front')

@section('content')
    @component('layouts.components.messages') @endcomponent

    <div class="container-fluid">
        <h1 class="page-title">{{ $page->title }}</h1>

        {!! $page->description !!}

    </div>
@endsection
