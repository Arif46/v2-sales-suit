@extends('email.base')

@section('main')

{{-- <p class="mb-1">Dear {{ $lead->family_name }},</p>
<p><strong>Hope this email finds you well.</strong><br></p>

<p>
	<span>
		We are writing to inform that you were holding an offer for the following university for your expected program.
	</span>
</p>

<p>
	The course is also available next year. If you are interested to start the course next year, you are advised to contact us as soon as possible.
</p>

<div style="margin-left: 50px;margin-right: 50px;">
	<p>
		<strong>University:</strong> {{ cn($enrollment, 'university.name') }}<br>
		<strong>Start Date:</strong> {{ dDate($enrollment->start_date) }}<br>
		<strong>Subject:</strong> {{ $enrollment->subject }}<br>
		<strong>Offer Type:</strong> {{ cn($enrollment, 'app_status.name', 'Not Specified') }}<br>
	</p>
</div>

<p>
	If you want to defer, please reply back this email. If you have already joined the course and do not want this email any more, please feel free to inform us.
</p> --}}

<p class="mb-1">Dear {{ $lead->given_name }},</p>
<p>
	<span>
		Hope this email finds you well.
	</span>
</p>

<p>
	<span>
		We are writing to inform that you were holding an offer for the following university for your expected program.
	</span>
</p>

<div style="margin-left: 50px;margin-right: 50px;margin-bottom: 25px;">

	<p>
		<strong>University:</strong> {{ cn($enrollment, 'university.name') }}<br>
		<strong>Start Date:</strong> {{ dDate($enrollment->start_date) }}<br>
		<strong>Subject:</strong> {{ $enrollment->subject }}<br>
		<strong>Offer Type:</strong> {{ cn($enrollment, 'app_status.name', 'Not Specified') }}<br>
	</p>

</div>

<p>
	If you want to defer, please reply back this email. If you have already joined the course and do not want this email any more, please feel free to inform us.
</p>

@endsection
