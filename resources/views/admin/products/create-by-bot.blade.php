@extends('layouts.back')

@section('content')
    <h1>@lang('Add new product by bot')</h1>

    <form method="post" action="{{ route('admin.products.store-by-bot') }}">
        @csrf

        <div class="card">
            <div class="card-body">
                <my-admin-product-by-bot
                        :all-categories="{{ $allcategories }}"
                        :all-brands="{{ $allbrands }}">
                </my-admin-product-by-bot>
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\Product'])
                    {{ route('admin.products.index') }}
                @endcomponent
            </div>
        </div>
    </form>
@endsection