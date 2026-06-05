@extends('layouts.front')

@section('content')
    <h1>@lang('List of creating products')</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-header">
            <a href="{{ route('seller.index') }}" class="btn btn-info btn-back"><i class="fa fa-arrow-left"></i></a>
        </div>
        <div class="card-body">

            <seller-seller-product-list>
            </seller-seller-product-list>

        </div>
    </div>
@endsection
