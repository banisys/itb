@extends('layouts.back')

@section('content')
    <h1>
        @lang('Messages')
        @php
            $num_messages = $user->unreadMessagesCount();
        @endphp
        @if ($num_messages)
            <span class="badge badge-pill badge-primary">{{ $num_messages }}</span>
        @endif
    </h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <admin-message-list
                    :all-cities="{{ $allcities }}"
                    :all-states="{{ $allstates }}"
                    :all-roles="{{ $allroles }}"
                    :init-data="{{ json_encode($messages) }}"
                    :user="{{ $user }}">
            </admin-message-list>
        </div>
    </div>
@endsection
