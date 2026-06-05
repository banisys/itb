@extends('layouts.back')

@section('content')
    <h1>@lang('Add new category')</h1>

    {{ Form::open(['method' => 'POST', 'route' => 'admin.categories.store']) }}
        <div class="card">
            <div class="card-body" style="overflow: visible;">
                @include('admin.categories.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\Models\Category'])
                    {{ route('admin.categories.index') }}
                @endcomponent
            </div>
        </div>
    {{ Form::close() }}
@endsection
