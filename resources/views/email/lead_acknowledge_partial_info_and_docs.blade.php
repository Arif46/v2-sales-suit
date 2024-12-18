@extends('email.base')

@section('main')
<p class="mb-1">Dear {{ $lead->given_name }},</p>

<p>
	<span>
		We hope this email finds you well.
		<br><br>
		We would like to thank you for sending us your partial information/ documents. Unfortunately we can still see the following information/documents are still outstanding.
	</span>
</p>

@endsection

