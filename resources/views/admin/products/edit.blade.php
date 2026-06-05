@extends('layouts.back')

@section('content')
    <h1>@lang('Edit Product')</h1>

    {{ Form::model($product, ['method' => 'PATCH', 'route' => ['admin.products.update', $product->id]]) }}
    <div class="card table-danger">

        <h5 class="card-header">{{ $product->name }}
            <a href="{{ $product->link }}" class="btn float-right btn-sm btn-primary" target="_blank"><i class="fa fa-eye"></i></a>
        </h5>
        <div class="card-body">
            @if ($product->status === 'a')
                <div class="alert alert-danger">
                    <span class="font-weight-bold">توجه: </span>
                    این کالا آرشیو شده است و منتشر نخواهد شد!
                </div>
            @endif

            @include('admin.products.form')
        </div>
        <div class="card-footer">
            @component('layouts.components.admin-buttons', ['modelclass' => 'App\Product'])
                {{ route('admin.products.index') }}
            @endcomponent
        </div>
    </div>
    {{ Form::close() }}
@endsection
