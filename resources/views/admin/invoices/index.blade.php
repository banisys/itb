@extends('layouts.back')

@section('content')
    <h1>@lang('Invoice')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">

        <div class="card-body">
            <admin-invoice-list
                    :data="{{ json_encode($invoices) }}"
                    :user="{{ $user }}">
            </admin-invoice-list>
        </div>
    </div>
@endsection
