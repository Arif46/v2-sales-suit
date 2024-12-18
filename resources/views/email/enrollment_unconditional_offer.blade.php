@extends('email.base')

@section('main')
<p class="mb-1">Dear {{ $lead->given_name }},</p>

<p>
	<strong>
	We are thrilled to inform that you have been granted an unconditional offer. The details of your offer can be seen and downloaded through our "Student Web Portal" and "Mobile App". Please check this offer carefully and do let us know if anything needs to be amended.
	</strong>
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
		<strong>Start Date:</strong> {{ dDate($enrollment->start_date, 'M Y') }}<br>
		<strong>Offer Type:</strong> {{ cn($enrollment, 'app_status.name') }}
	</p>

</div>

<p>
	Kindly be informed, you do need to accept the offer as soon as possible otherwise the university may withdraw the offer.
</p>
@endsection
