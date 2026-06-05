@extends('layouts.back')

@section('content')
<h1>کارشناسان فنی</h1>

@include('layouts.components.messages')

<div class="card">
    <div class="card-body">
        <admin-report-tech-workers-list :user="{{ $user }}" :all-admins="{{ json_encode($all_admins) }}"></admin-report-tech-workers-list>
    </div>
</div>
@endsection
