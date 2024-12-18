@extends('email.base')

@section('main')
<p class="mb-1">Dear {{ $lead->given_name }},</p>

<p>
	We have applied for you to study in the {{ cn($enrollment, 'country.name', 'UK') }}, however, unfortunately we will need to terminate your following application as it has taken you longer than the permissible timeframe to respond, and this inevitably means that you will miss this existing intake.
</p>

<p>
	If you wish to reconsider your application for further progression, we urge you to contact us immediately, to ensure no further delay is appended to your application. We are appreciative of your current situation and difficulties to obtain your study permit on time. As such, we could request from the university to defer your program to the next available intake.
</p>
@endsection
