@extends('email.base')

@section('main')
<p class="mb-1">Dear {{ $lead->given_name }},</p>

<p>
	We have received your Financial Guarantee Letter / tuition fees payment receipt and have requested the university to process this further to issue your Visa Letter / COE / CAS. We will contact you as soon as we get any response from them.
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

@endsection
