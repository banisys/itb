@extends('layouts.back')

@section('content')
    <h1>عملکرد فروش</h1>

    <div class="card">

        <div class="card-body">
            <admin-report-sales-chart
                :user="{{ $user }}"
                :users="{{ $salesExperts }}"
                :categories="{{$categories}}"
            ></admin-report-sales-chart>
        </div>
    </div>
@endsection