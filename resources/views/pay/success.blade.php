@extends('layouts.front')

@section('content')
    @component('layouts.components.messages') @endcomponent

    <div class="container-fluid">
        <h1 class="page-title">{{ $page->title }}</h1>


        @if ($page->description)
            {!! str_replace(['{order_num}', '{amount}', '{updated_at}'], [$order->order_num, number_format($order->amount), $order->updated_at], $page->description)  !!}
        @else
            <div class="card bg-primary text-white" style="margin: auto;max-width: 600px;">
                <div class="card-header">
                    سفارش، پرداخت و تایید شد.
                </div>
                <div class="card-body p-3">
                    <table class="table table-warning shadow">
                        <tr>
                            <td>شماره سفارش</td>
                            <td>{{ $order->order_num }}</td>
                        </tr>
                        <tr>
                            <td>مبلغ</td>
                            <td class="num-fa">{{ number_format($order->amount) }} تومان</td>
                        </tr>
                        <tr>
                            <td>تاریخ پرداخت</td>
                            <td class="num-fa en" dir="ltr">{{ $order->updated_at }}</td>
                        </tr>
                        <tr>
                            <td>توضیحات</td>
                            <td>{{ $order->description }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        @endif

    </div>
@endsection
