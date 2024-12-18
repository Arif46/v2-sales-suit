@extends('email.sams_email.foundation')

@section('subject', $info['header'])

@section('content')

@if($demo_booking->status=='confirmed')

<span style="font-size: 14px; margin-bottom: 25px; display: block;">
Dear
<strong>{{ $demo_booking->first_name }} {{ $demo_booking->last_name }}</strong>,
<br>
Your book a demo request is confirmed, please see your appointment summary below.

<br><br>
This demo booking appointment is confirmed with <strong>{{ $admin->name }}</strong> at <strong>{{ now()->parse($demo_booking->booking_date_time_local)->format('h:i A') }} on {{ now()->parse($demo_booking->booking_date_time_local)->format('d F Y') }} {{ $demo_booking->timezone }} local time</strong>.

@if($demo_booking->meeting_media_url)
	To participate in this meeting please! visit this link: <a href="{{ $demo_booking->meeting_media_url }}">{{ $demo_booking->meeting_media_url }}</a>.
@endif

<br><br>

For further information please contact at <strong>SAMS Global</strong>.
</span>

@elseif($demo_booking->status=='declined')

<span style="font-size: 14px; margin-bottom: 25px; display: block;">
Dear
<strong>{{ $demo_booking->first_name }} {{ $demo_booking->last_name }}</strong>,
<br><br>
Sorry to inform you. Your demo booking request schedule for <strong>{{ now()->parse($demo_booking->booking_date_time_local)->toDayDateTimeString() }} on {{ $demo_booking->timezone }} local time</strong> was canceled.
<br><br>
For further information please contact at <strong>SAMS Global</strong>.
</span>

@endif

@endsection