@extends('layouts.back')

@section('content')
<h1>فهرست آگهی ها</h1>

@component('layouts.components.messages') @endcomponent

<div class="card">
    <div class="card-body">
        <admin-ad-list :user="{{ $user }}"></admin-ad-list>
    </div>
</div>
@endsection
