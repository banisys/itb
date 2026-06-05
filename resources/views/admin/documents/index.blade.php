@extends('layouts.back')

@section('content')
    <h1>احراز اطلاعات</h1>

    {{-- @component('layouts.components.messages') @endcomponent --}}

    <div class="card">
        <admin-infos-verification
                :statistics="{{json_encode($statistics)}}"
                :user="{{ auth()->user()->load('role') }}"></admin-infos-verification>
        {{--        <div class="card-body">--}}
        {{--            <admin-document-list :user="{{ auth()->user()->load('role') }}"></admin-document-list>--}}
        {{--        </div>--}}
    </div>
@endsection