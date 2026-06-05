@extends('layouts.front')

@section('content')
    {{-- breadcrumb --}}
    <div class="container">
        @component('layouts.components.breadcrumb', ['items_202110' => $breadcrumb])@endcomponent
    </div>
    {{-- breadcrumb --}}


@endsection
