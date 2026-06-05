@extends('layouts.back')

@section('content')
    <admin-laboratory-google-search :user="{{ $user }}" :favorite-suggestions="{{$favoriteSuggestions}}"></admin-laboratory-google-search>
@endsection
