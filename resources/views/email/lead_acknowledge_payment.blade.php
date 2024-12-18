@extends('email.base')

@section('main')

<p class="mb-1">Dear {{ $lead->given_name }},</p>

<p>
	<span>
		We hope this email finds you well.
		<br><br>
		We would like to thank you for sending us the payment requested. We shall process your application, conduct the assessment and get back to you in short time.
	</span>
</p>

@endsection
