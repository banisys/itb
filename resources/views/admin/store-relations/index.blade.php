@extends('layouts.back')

@section('content')
    <h1>لیست ارتباطات کارشناسان فروش</h1>

    @component('layouts.components.messages') @endcomponent

    <div class="card">
        <div class="card-body">
            <admin-store-relation-list :all-sales-experts="{{ $allSalesExperts }}"
                                       :user="{{ $user }}">
            </admin-store-relation-list>
        </div>
    </div>
@endsection
