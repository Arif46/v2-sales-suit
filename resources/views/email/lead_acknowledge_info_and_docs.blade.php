@extends('email.base')

@section('main')
<p class="mb-1">Dear {{ $lead->given_name }},</p>

<p>
	<span>
		We hope this email finds you well.
		<br><br>
		We would like to thank you for sending us your information and documents. Our assigned personnel will review them and get back in touch with you as soon as possible.
	</span>
</p>

@endsection

