@extends('layouts.front')

@section('content')
    <h1>@lang('Inbox')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card user-content">
        <div class="card-header">
            <a href="{{ route('user.messages.create') }}" class="btn btn-primary float-left">@lang('Send new message to admin')</a>
            <a href="{{ route('user.index') }}" class="btn btn-primary btn-back"><i class="fa fa-arrow-left"></i></a>
        </div>
        <div class="card-body">
            <user-message-list
                    :data="{{ json_encode($messages) }}">
            </user-message-list>
        </div>
    </div>
@endsection
