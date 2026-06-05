@extends('layouts.back')

@section('content')
    <h1>@lang('Edit CField')</h1>

    <form method="post" action="{{ route('admin.c-fields.update', $cfield->id) }}">
        @csrf
        @method('PATCH')

        <div class="card">
            <h5 class="card-header">{{ $cfield->label }}</h5>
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


