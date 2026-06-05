@extends('layouts.back')

@section('content')
    <h1>@lang('Edit product bot')</h1>

    <form method="post" action="{{ route('admin.product-bots.update', $productbot->id) }}">
        @csrf
        @method('PATCH')

        <div class="card">
            <h5 class="card-header">
                {{ $productbot->domain }}
            </h5>
            <div class="card-body">
                @include('admin.product-bots.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\ProductBot'])
                    {{ route('admin.product-bots.index') }}
                @endcomponent
            </div>
        </div>
    </form>
@endsection


