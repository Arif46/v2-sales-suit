@extends('email.base')

@section('main')

<p>Dear {{ $lead->given_name }},</p>

<p>
	<span>
		We are thrilled to inform you that you have been granted a Conditional Offer for the following:
	</span>
</p>

<div style="margin-left: 50px;margin-right: 50px;margin-bottom: 25px;">

	<p>
		<strong>Destination:</strong>{{ cn($enrollment, 'country.name') }}<br>
		<strong>University:</strong>
		<img src="{{ $message->embed(flag_url(cn($enrollment, 'country.iso_3166_2', '#'))) }}" alt="{{ cn($enrollment, 'country.name') }}" style="border-radius: 50%; height: 16px;"/>
		{{ cn($enrollment, 'university.name') }}
		<br>
		<strong>Subject:</strong> {{ $enrollment->subject }}<br>
		<strong>Course Level:</strong> {{ cn($enrollment, 'level.name') }}<br>
		<strong>Start Date:</strong> {{ dDate($enrollment->start_date, 'M Y') }}<br>
		<strong>Offer Status:</strong> {{ cn($enrollment, 'app_status.name') }}<br>
		<br>
		As you require certain conditions to fulfil the condition(s), in order to get an Un-Conditional offer please send us the following documents;<br><br>
		
		<strong>Conditions:</strong>

		@if($enrollment->conditions()->where('status', 0)->exists())					
		@foreach($enrollment->conditions()->where('status', 0)->get() as $key=>$row)
		<div style="display: flex;width: 100%;border: 1px solid #bbc8cf;border-radius: 4px;">
			<div style="width: 95%;background: #e3e6e8;padding: 5px 10px 0;border-top-left-radius: 4px;border-bottom-left-radius: 4px;"><span style="color: #3f3d3d;">{{ $row->condition_text }}</span></div>
			<div style="width: 5%"><img src="{{ asset('assets/img/check_round.PNG') }}" class="img-responsive" style="border-top-right-radius: 4px;border-bottom-right-radius: 4px;width: 100%;"></div>
		</div>
		@endforeach
		@else
		Found no condition.
		@endif

	</p>

</div>

<p>
	<strong>
		You can view and download your offer through our "Student Web Portal" and "Mobile App". Please note that you need to accept the offer within the stated deadline @if($enrollment->tution_deadline) of ({{ dDate($enrollment->tution_deadline) }}) @endif otherwise the university may withdraw the offer. 
	</strong>
</p>

<p>
	Your kind cooperation will be highly appreciated. We would like recommend that you make a visit to our office or contact us to further understand the requirements and process.
</p>
@endsection
