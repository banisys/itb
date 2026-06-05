@extends('layouts.back')

@section('content')
    <h1>@lang('Add New CField')</h1>

    <form method="post" action="{{ route('admin.c-fields.store') }}">
        @csrf

        <div class="card">
            <div class="card-body">
                @include('admin.c-fields.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\CField'])
                    {{ route('admin.c-fields.index') }}
                @endcomponent
            </div>
        </div>
    </form>
@endsection