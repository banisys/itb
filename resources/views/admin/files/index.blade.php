@extends('layouts.back')

@section('content')
    <h1>@lang('Media Manager')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">

            <admin-files-list
                    :user="{{ $user }}"
            >
            </admin-files-list>

        </div>
    </div>
@endsection
