@extends('layouts.back')

@section('content')
    <h1>@lang('Edit bank')</h1>

    {{ Form::model($bank, ['method' => 'PATCH', 'route' => ['admin.banks.update', $bank->id]]) }}
        <div class="card">
            <h5 class="card-header">{{ $bank->name }}</h5>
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


