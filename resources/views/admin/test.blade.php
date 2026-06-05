@extends('layouts.back')

@section('content')
    <h1>@lang('Test')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <admin-test-home>
            </admin-test-home>
        </div>
    </div>
@endsection
