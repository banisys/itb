@extends('layouts.back')

@section('content')
    <h1>@lang('Select Products')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <admin-select-product-list
                    :user="{{ $user }}">
            </admin-select-product-list>
        </div>
    </div>
@endsection
