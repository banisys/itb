@extends('layouts.back')

@section('content')
    <h1>مدیریت مالی آگهی ها</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <admin-transaction-list :data="{{ json_encode($transactions) }}" :user="{{ $user }}"></admin-transaction-list>
        </div>
    </div>
@endsection
