@extends('layouts.back')

@section('content')
    <h1>گروه های پشتیبانی</h1>

    @include('layouts.components.messages')

    <div class="card">
        <div class="card-body">
            <ticketing-groups-list
                    :user="{{ $user }}"
                    :users="{{ json_encode($users) }}"
            ></ticketing-groups-list>
        </div>
    </div>
@endsection
