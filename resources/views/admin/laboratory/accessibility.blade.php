@extends('layouts.back')

@section('content')
    <admin-laboratory-accessibility
        :user="{{ $user }}"
        :roles="{{$roles}}"
    ></admin-laboratory-accessibility>
@endsection