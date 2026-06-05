@extends('layouts.back')

@section('content')
    <h1>@lang('Edit Widget')</h1>

    <form method="post" action="{{ route('admin.product-bot-readers.update', $productbotreader->id) }}">
        @csrf
        @method('PATCH')

        <div class="card">
            <h5 class="card-header">{{ $productbotreader->user->seller->store_name }}</h5>
            <div class="card-body">
                @include('admin.product-bot-readers.form')
            </div>
            <div class="card-footer">
                @component('layouts.components.admin-buttons', ['modelclass' => 'App\ProductBotReader', ])
                    {{ route('admin.product-bot-readers.index') }}
                @endcomponent
            </div>
        </div>
    </form>
@endsection