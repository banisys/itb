@extends('layouts.back')

@section('content')
    <h1>@lang('Discount Code Log')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">

        <div class="card-body">
            <admin-discount-code-log-list
                    :data="{{ json_encode($discountCodeLogs) }}"
                    :user="{{ $user }}">
            </admin-discount-code-log-list>
        </div>
    </div>
@endsection
