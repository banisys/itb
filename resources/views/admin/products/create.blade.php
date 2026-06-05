@extends('layouts.back')

@section('content')
    <h1>@lang('Add new product')</h1>

    {{ Form::open(['method' => 'POST', 'route' => 'admin.products.store']) }}
    <div class="card">
        <div class="card-body">
            @include('admin.products.form')
        </div>
        <div class="card-footer">
            @component('layouts.components.admin-buttons', ['modelclass' => 'App\Product'])
                {{ route('admin.products.index') }}
            @endcomponent
        </div>
    </div>
    {{ Form::close() }}
@endsection