@extends('layouts.front')

@section('content')
    @component('layouts.components.messages') @endcomponent

    <div class="container-fluid">
        <h1 class="page-title">{{ $page->title }}</h1>

        {!! $page->description !!}

        <my-pasargad-thank-you-page :form-data="{{ json_encode($formData) }}"></my-pasargad-thank-you-page>
    </div>
@endsection
