@extends('layouts.back')

@section('content')
    <h1>@lang('Add New Seller')</h1>

    {{ Form::open(['method' => 'POST', 'route' => 'admin.sellers.store']) }}
    <div class="card">
        <div class="card-body">
            @include('admin.sellers.form')
        </div>
        <div class="card-footer">
            @component('layouts.components.admin-buttons', ['modelclass' => 'App\Seller'])
                {{ route('admin.sellers.index') }}
            @endcomponent
        </div>
    </div>
    {{ Form::close() }}
@endsection
