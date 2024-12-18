@extends('email.base')

@section('main')
<p class="mb-1">Dear {{ $lead->given_name }},</p>

<p>
	We are thrilled to inform you that we have received your Visa Letter/COE/CAS statement.  The Visa Letter/COE/CAS can be seen and downloaded through our "Student Web Portal" and "Mobile App". Please check the Visa Letter/COE/CAS carefully and do let us know if anything needs to be amended.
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
	</p>

</div>

{{-- <p>
	<strong>
		Please download a copy of your offer letter:
	</strong><br>
	<a href="#" disabled>Download Link</a>
</p> --}}
@endsection
