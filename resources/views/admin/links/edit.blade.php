@extends('layouts.back')

@section('content')
    <h1>@lang('Edit Link')</h1>

    <form method="post" action="{{ route('admin.links.update', $link->id) }}">
        @csrf
        @method('PATCH')

        <div class="card">
            <h5 class="card-header">{{ $link->title }}</h5>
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


