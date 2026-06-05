@extends('layouts.front')

@section('content')
    {{-- breadcrumb --}}
    <div class="container">
        @component('layouts.components.breadcrumb',  ['modules' => $modules])@endcomponent
    </div>
    {{-- breadcrumb --}}

    <div class="container">
        <h1 class="page-title">
            {{ $page->title }}
        </h1>

        <div class="bg-white p-3 shadow-sm mb-3">
            {!! $page->description !!}
        </div>
    </div>
@endsection
