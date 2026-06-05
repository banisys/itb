@extends('layouts.back')

@section('content')
<h1>فهرست رزومه ها</h1>

@include('layouts.components.messages')

<div class="card">
    <div class="card-body">
        <admin-career-list :user="{{ auth()->user() }}"></admin-career-list>
    </div>
</div>
@endsection
