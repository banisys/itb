@extends('layouts.back')

@section('content')
    <h1>بروزرسانی محصولات از منابع دیگر</h1>

    @component('layouts.components.messages') @endcomponent

    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#digikala" role="tab">دیجی کالا</a>
        </li>
        <li>
            <a class="nav-link disabled" data-toggle="tab" href="#soon" role="tab">بزودی...</a>
        </li>
    </ul>

    <div class="card">
        <div class="card-body text-center">
            <div class="tab-content" id="myTabContent">
                <div id="digikala" class="tab-pane fade in active show">
                    <admin-read-digikala
                        :category-remaining="{!! $categoryRemaining !!}"
                        :product-remaining="{!! $productRemaining !!}"
                        :user="{{ $user }}"
                    >
                    </admin-read-digikala>
                </div>
            </div>
        </div>
    </div>
@endsection
