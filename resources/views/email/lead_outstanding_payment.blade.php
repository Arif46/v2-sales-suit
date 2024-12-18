@extends('email.base')

@section('main')

<p class="mb-1">Dear {{ $lead->given_name }},</p>

<p>
	<span>
		A Refundable deposit is requested.
	</span>
</p>

<p>
	
	In order to proceed with your application, we request you to pay a refundable deposit for our services.
	<br><br>
	This deposit is requested to offer fast track services to avoid unnecessary delay in the processing application that enable us to provide adequate support and services to you.
	<br><br>
	<strong>Amount to pay: {{ $currency }} {{ nf($pending_amount) }}</strong>
	<br><br>
	Please pay the above amount and use your <strong>{{ $lead->query_number }}</strong>. number as your “Payment Reference” to help us tracking your payment. 
	<br><br>
	Please send us the copy of proof of payment. Please find the payment methods below and choose the suitable one.
	<br><br>
	Payment Methods: <strong>{{ implode(', ', $payment_methods) }}</strong>
	<br>
	Bank Information: <strong>{{ $bank_information }}</strong>
</p>

@endsection
