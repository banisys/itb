@extends('layouts.back')

@section('content')
    <h1>@lang('Edit Widget')</h1>

    <form method="post" action="{{ route('admin.widgets.update', $widget->id) }}">
        @csrf
        @method('PATCH')

        <div class="card">
            <h5 class="card-header">{{ $widget->title }}</h5>
            <div class="card-body">
                @include('admin.widgets.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\Widget', 'extra' => 'copy'])
                    {{ route('admin.widgets.index') }}
                @endcomponent
            </div>
        </div>
    </form>
@endsection