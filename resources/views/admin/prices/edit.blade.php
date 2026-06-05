@extends('layouts.back')

@section('content')
    <h1>@lang('Edit pricing product')</h1>

    <form method="post" action="{{ route('admin.prices.update', $price->id) }}">
        @csrf
        @method('PATCH')

        <div class="card">
            <h5 class="card-header">
                {{ $product->name }}
                <a href="{{ $product->link }}" class="btn float-right btn-sm btn-primary"
                   target="_blank"><i class="fa fa-eye"></i></a>

                <a href="{{ $price->user->seller->link }}" class="btn btn-link"
                   target="_blank">
                    {{ $price->user->seller->store_name }}
                    <i class="fa fa-external-link"></i>
                </a>
            </h5>
            <div class="card-body">
                @include('admin.prices.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\Price'])
                    {{ route('admin.prices.index') }}
                @endcomponent
            </div>
        </div>
    </form>
@endsection


