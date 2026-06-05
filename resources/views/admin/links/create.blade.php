@extends('layouts.back')

@section('content')
    <h1>@lang('Add New Link')</h1>

    <form method="post" action="{{ route('admin.links.store') }}">
        @csrf

        <div class="card">
            <div class="card-body">
                @include('admin.links.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\Link'])
                    {{ route('admin.links.index') }}
                @endcomponent
            </div>
        </div>
    </form>
@endsection