@extends('layouts.front')

@section('content')

	<div class="container">
        <div class="col-xs-12 col-sm-12 col-tm-12 col-md-12 col-lg-5 m-auto">
            @component('layouts.components.messages', ['success' => $transaction['message']]) @endcomponent
            <table class="table table-light table-striped table-bordered text-center rtl">
                <tr>
                    <td>شماره پیگیری</td>
                    <td>{{ $transaction['referenceId'] }}</td>
                </tr>
                <tr>
                    <td>تاریخ</td>
                    <td class="ltr">{{ $transaction['date'] }}</td>
                </tr>
                <tr>
                    <td>مبلغ پرداختی</td>
                    <td class="rtl">{{ number_format($transaction['cost']).' تومان' }}</td>
                </tr>
            </table>
        </div>
    </div>

@endsection
