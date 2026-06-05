@extends('layouts.back')

@section('content')
    <h1>@lang('Edit State')</h1>

    <form method="post" action="{{ route('admin.states.update', $state->id) }}">
        @csrf
        @method('PATCH')

        <div class="card">
            <h5 class="card-header">{{ $state->name }}</h5>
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
