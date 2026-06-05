@extends('layouts.back')

@section('content')
    <div>
        <h1>
            مدیریت پاساژ ها
        </h1>
        <admin-passages
                :user="{{$user}}"
                :states="{{json_encode($states)}}"
        />
    </div>
@endsection
