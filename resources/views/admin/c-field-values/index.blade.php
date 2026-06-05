@extends('layouts.back')

@section('content')
    <h1>مقادیر در اتریبیوت ها</h1>

{{--    @component('layouts.components.messages') @endcomponent--}}

    <div class="card">
        <c-field-values-management
                :ref="'cFieldValuesManagement'"
                :user="{{ json_encode($user) }}"
                :groups="{{ json_encode($groups) }}"
        ></c-field-values-management>
    </div>
@endsection
