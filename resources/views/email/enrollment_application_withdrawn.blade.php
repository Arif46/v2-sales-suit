@extends('email.base')

@section('main')
<p class="mb-1">Dear {{ $lead->given_name }},</p>

<p>
	<span>Sorry, your application has been withdrawn.</span><br>
	<span>
		We regret to inform you that unfortunately we have received the withdrawn confirmation on your following application:
	</span>
</p>

<div style="margin-left: 50px;margin-right: 50px;margin-bottom: 25px;">

	<p>
		<strong>Destination:</strong> {{ cn($enrollment, 'country.name') }}<br>
		<strong>University:</strong>
		{{-- <img src="{{ $message->embed(flag_url(cn($enrollment, 'country.iso_3166_2', '#'))) }}" alt="{{ cn($enrollment, 'country.name') }}" style="border-radius: 50%; height: 16px;"/> --}}
		{{ cn($enrollment, 'university.name') }}
		<br>
		<strong>Subject:</strong> {{ $enrollment->subject }}<br>
		<strong>Course Level:</strong> {{ cn($enrollment, 'level.name') }}<br>
		<strong>Start Date:</strong> {{ dDate($enrollment->start_date, 'M Y') }}
		<br><br>
		<strong>Reason:</strong> {{ $enrollment->rejected_reason ?? 'Not Specified' }}

	</p>

</div>

<p>
	<span>
	We understand that this is not the expected outcome for you. If you would like us to proceed with your application for other universities, please inform us at your earliest convenience.
	</span>
</p>

<p>
	<strong>
		You can track your application progress through our "Student Web Portal" and "Mobile App"
	</strong>
</p>
@endsection
