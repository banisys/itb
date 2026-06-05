@extends('layouts.front')

@section('content')

    <div class="container">
        <div class="col-xs-12 col-sm-12 col-tm-12 col-md-12 col-lg-5 m-auto">
            @component('layouts.components.messages', ['danger' => $transaction['message']]) @endcomponent
        </div>
    </div>

@endsection
