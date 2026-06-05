@extends('layouts.back')

@section('content')
    <h1>@lang('Discount Code')</h1>

    @component('layouts.components.messages') @endcomponent
    <div class="card">
        <div class="card-body">
            <admin-discount-code-list
                    :data="{{ json_encode($discountCodes) }}"
                    :user="{{ $user }}">
            </admin-discount-code-list>
        </div>
    </div>
@endsection
