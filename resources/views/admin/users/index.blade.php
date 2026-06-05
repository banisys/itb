@extends('layouts.back')

@section('content')
    <h1>@lang('Users')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <admin-user-list
                    :user="{{ $user }}"
                    :allroles="{{ $allroles }}"
                    :allstates="{{ $allstates }}"
                    :allcities="{{ $allcities }}"
            >
            </admin-user-list>
        </div>
    </div>
@endsection
