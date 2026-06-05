@extends('layouts.back')

@section('content')
    <h1>@lang('Edit brand')</h1>

    {{ Form::model($brand, ['method' => 'PATCH', 'route' => ['admin.brands.update', $brand->id]]) }}
        <div class="card">
            <h5 class="card-header">{{ $brand->name }}</h5>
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