@extends('layouts.back')

@section('content')
    <h1> @lang('Settings') @lang('Reports')</h1>
    @include('layouts.components.messages')

    <div class="card">
        <div class="card-body">
            <admin-report-setting-list
                :user="{{ $user }}">
            </admin-report-setting-list>
        </div>
    </div>
@endsection