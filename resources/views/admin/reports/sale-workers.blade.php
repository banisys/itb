@extends('layouts.back')

@section('content')
<h1>کارشناسان فروش</h1>

@include('layouts.components.messages')

<div class="card">
    <div class="card-body">
        <admin-report-sale-workers-list :user="{{ $user }}"></admin-report-sale-workers-list>
    </div>
</div>
@endsection
