@extends('email.sams_email.foundation')

@section('subject', $info['header'])

@section('content')

<span style="font-size: 14px; margin-bottom: 25px; display: block;">
Dear
<strong>{{ $demo_booking->first_name }} {{ $demo_booking->last_name }}</strong>,
<br><br>
Your demo booking is rescheduled with <strong>{{ $admin->name }}</strong> at <strong>{{ $info['appointment_datetime_local']->format('h:i A') }} on {{ $info['appointment_datetime_local']->format('d F Y') }} {{ $demo_booking->timezone }} local time</strong>.

@if($demo_booking->meeting_media_url)
	To participate in this meeting please! visit this link: <a href="{{ $demo_booking->meeting_media_url }}">{{ $demo_booking->meeting_media_url }}</a>.
@endif

<br><br>

For further information please contact to <strong>appointment@samslgobal.co.uk</strong> email address.
</span>

@endsection