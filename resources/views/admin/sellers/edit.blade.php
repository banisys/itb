@extends('layouts.back')

@section('content')
    <h1>@lang('Edit Store')</h1>

    {{ Form::model($seller, ['method' => 'PATCH', 'route' => ['admin.sellers.update', $seller->id]]) }}
    <div class="card">
        <h5 class="card-header">{{ $seller->store_name }}</h5>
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
