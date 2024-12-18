@extends('email.base')

@section('main')
<p class="mb-1">Dear {{ $lead->family_name }},</p>
<p><strong>We have received your conditional offer.</strong><br></p>

<p>
	<span>
		We are thrilled to inform you that you have been granted a Conditional Offer for the following:
	</span>
</p>

<div style="margin-left: 50px;margin-right: 50px;">
	<p>
		<strong>University:</strong> {{ cn($enrollment, 'university.name') }}<br>
		<strong>Subject:</strong> {{ $enrollment->subject }}<br>
		<strong>Course Level:</strong> {{ cn($enrollment, 'level.name') }}<br>
		<strong>Start Date:</strong> {{ dDate($enrollment->start_date) }}<br>
		<strong>Offer Status:</strong><br>
		As you require certain conditions to fulfil the condition(s), in order to get an Un-Conditional offer please send us the following documents;<br>
		<strong>Conditions:</strong><br>
		
		@foreach($enrollment->conditions()->where('status', 0)->get() as $key=>$row)
		<span style="display: block;">{{ $key+1 }}. {{ $row->condition_text }}</span>
		@endforeach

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
