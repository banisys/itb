@extends('layouts.front')

@section('content')

    {{-- breadcrumb --}}
    @component('layouts.components.breadcrumb', ['items' => $breadcrumb])
    @endcomponent
    {{-- breadcrumb --}}

    @component('layouts.components.messages') @endcomponent

    <div class="container">
        <h1 class="page-title">
            <i class="fa fa-cubes mr-1"></i>لیست کالاهای سایت شما
        </h1>
        <div class="bg-white p-3 rounded shadow-sm mb-4" style="min-height: 600px;">
            <seller-sb-product-list :categories="{{ $sbCategories }}"></seller-sb-product-list>
        </div>
    </div>
@endsection
