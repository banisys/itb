@extends('layouts.back')

@section('content')
    <h1>@lang('Add new widget')</h1>

    <form method="post" action="{{ route('admin.widgets.store') }}">
        @csrf

        <div class="card">
            <div class="card-body">
                @include('admin.widgets.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\Widget'])
                    {{ route('admin.widgets.index') }}
                @endcomponent
            </div>
        </div>
    </form>
@endsection