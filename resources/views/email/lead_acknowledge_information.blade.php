@extends('email.base')

@section('main')
<p class="mb-1">Dear {{ $lead->given_name }},</p>

<p>
	<span>
		We hope this email finds you well.
		<br><br>
		We would like to thank you for sending us the outstanding information. Your information will be assessed by our consultant and we will get back to you in short time.
	</span>
</p>

@endsection
