@extends('layouts.error')

@section('title')410 - Gone!@endsection
@section('content')
    <h1>410 - Gone!</h1>
    <hr />
    <div class="alert alert-danger mt-5 mb-5">@lang('The requested url was not found!')</div>
    <div class="text-center">
        <a href="{{ URL::to('/') }}" class="btn btn-info btn-lg">@lang('Return to home page')</a>
    </div>
@endsection
