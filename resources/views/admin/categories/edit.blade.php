@extends('layouts.back')

@section('content')
    <h1>@lang('Edit Category')</h1>
    {{ Form::model($category, ['method' => 'PATCH', 'route' => ['admin.categories.update', $category->id]]) }}
    <div class="card">
        <h5 class="card-header">{{ $category->name }}</h5>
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
