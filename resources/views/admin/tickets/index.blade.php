@extends('layouts.back')

@section('content')
    <h1>تیکت های پشتیبانی</h1>

    @include('layouts.components.messages')

    <div class="card">
        <div class="card-body">
            <tickets-list
                    :departments="{{ json_encode($departments) }}"
                    :user="{{ $user }}"
            ></tickets-list>
        </div>
    </div>
@endsection
