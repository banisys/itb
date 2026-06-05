@extends('layouts.back')

@section('content')
    <h1>@lang('Add new brand')</h1>

    {{ Form::open(['method' => 'POST', 'route' => 'admin.brands.store']) }}
        <div class="card">
            <div class="card-body">
                @include('admin.brands.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\Brand'])
                    {{ route('admin.brands.index') }}
                @endcomponent
            </div>
        </div>
    {{ Form::close() }}
@endsection
