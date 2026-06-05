@extends('layouts.back')

@section('content')
    <h1>@lang('Add New State')</h1>

    <form method="post" action="{{ route('admin.states.store') }}">
        @csrf

        <div class="card">
            <div class="card-body">
                @include('admin.states.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\State'])
                    {{ route('admin.states.index') }}
                @endcomponent
            </div>
        </div>
    </form>
@endsection
