@extends('layouts.back')

@section('content')
    <h1>@lang('Edit Guaranty')</h1>

    {{ Form::model($guaranty, ['method' => 'PATCH', 'route' => ['admin.guaranties.update', $guaranty->id]]) }}
    <div class="card">
        <h5 class="card-header">{{ $guaranty->name }}</h5>
        <div class="card-body">
            @include('admin.guaranties.form')
        </div>
        <div class="card-footer">
            @component('layouts.components.admin-buttons', ['modelclass' => 'App\Guaranty'])
                {{ route('admin.guaranties.index') }}
            @endcomponent
        </div>
    </div>
    {{ Form::close() }}
@endsection