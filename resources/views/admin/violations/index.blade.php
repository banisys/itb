@extends('layouts.back')

@section('content')
    <h1>@lang('Violations')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <admin-violation-list
                    :user="{{ $user }}"
            >
            </admin-violation-list>
        </div>
    </div>
@endsection
