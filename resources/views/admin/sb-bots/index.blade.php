@extends('layouts.back')

@section('content')
    <h1>ربات های سایت خوان</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <admin-sb-bot-list :user="{{ $user }}"></admin-sb-bot-list>
        </div>
    </div>
@endsection
