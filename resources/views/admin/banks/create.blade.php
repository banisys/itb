@extends('layouts.back')

@section('content')
    <h1>@lang('Add new bank')</h1>

    {{ Form::open(['method' => 'POST', 'route' => 'admin.banks.store']) }}
        <div class="card">
            <div class="card-body">
                @include('admin.banks.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\Bank'])
                    {{ route('admin.banks.index') }}
                @endcomponent
            </div>
        </div>
    {{ Form::close() }}
@endsection