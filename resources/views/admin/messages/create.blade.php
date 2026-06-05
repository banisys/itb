@extends('layouts.back')

@section('content')
    <h1>@lang('Send New Message')</h1>

    <form method="post" action="{{ route('admin.messages.store') }}">
        @csrf

        <div class="card">
            <div class="card-body">
                @include('admin.messages.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\Message'])
                    {{ route('admin.messages.index') }}
                @endcomponent
            </div>
        </div>
    </form>
@endsection