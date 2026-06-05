@extends('layouts.front')

@section('content')

    {{--    TODO: Change the text and style.--}}
	Thank You :)

	<form id="pay-form" class="d-none" method="post" action="https://pep.shaparak.ir/gateway.aspx">
		invoiceNumber<input type="text" name="invoiceNumber" value="{{ isset($thankYouData['invoiceNumber']) ? $thankYouData['invoiceNumber'] : Session::pull('adThankYouData.invoiceNumber') }}" /><br />
		invoiceDate<input type="text" name="invoiceDate" value="{{ isset($thankYouData['invoiceDate']) ? $thankYouData['invoiceDate'] : Session::pull('adThankYouData.invoiceDate') }}" /><br />
		amount<input type="text" name="amount" value="{{ isset($thankYouData['amount']) ? $thankYouData['amount'] : Session::pull('adThankYouData.amount') }}" /><br />
		terminalCode<input type="text" name="terminalCode" value="{{ isset($thankYouData['terminalCode']) ? $thankYouData['terminalCode'] : Session::pull('adThankYouData.terminalCode') }}" /><br />
		merchantCode<input type="text" name="merchantCode" value="{{ isset($thankYouData['merchantCode']) ? $thankYouData['merchantCode'] : Session::pull('adThankYouData.merchantCode') }}" /><br />
		redirectAddress<input type="text" name="redirectAddress" value="{{ isset($thankYouData['redirectAddress']) ? $thankYouData['redirectAddress'] : Session::pull('adThankYouData.redirectAddress') }}" /><br />
		timeStamp<input type="text" name="timeStamp" value="{{ isset($thankYouData['timeStamp']) ? $thankYouData['timeStamp'] : Session::pull('adThankYouData.timeStamp') }}" /><br />
		action<input type="text" name="action" value="{{ isset($thankYouData['action']) ? $thankYouData['action'] : Session::pull('adThankYouData.action') }}" /><br />
		sign<input type="text" name="sign" value="{{ isset($thankYouData['sign']) ? $thankYouData['sign'] : Session::pull('adThankYouData.sign') }}" /><br />
		<input type="submit" value="Checkout" />
	</form>

	<script type="application/javascript">document.getElementById('pay-form').submit()</script>

@endsection
