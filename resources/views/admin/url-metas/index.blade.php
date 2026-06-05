@extends('layouts.back')

@section('content')
    <h1>@lang('All Metas')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <admin-url-meta-list
                    :user="{{ $user }}">
            </admin-url-meta-list>
        </div>
    </div>
@endsection
