@extends('email.sams_email.foundation')

@section('subject', $info['header'])

@section('content')

<span style="font-size: 14px; margin-bottom: 25px; display: block;">
Dear
<strong>{{ $demo_booking->first_name }} {{ $demo_booking->last_name }}</strong>,
<br><br>
Thank you for your demo booking request!. Your preferred time to schedule a demo on <strong>{{ now()->parse($demo_booking->booking_date_time_local)->toDayDateTimeString() }} on {{ $demo_booking->timezone }} local time</strong>. We will get in touch at the earliest to confirm an appointment by email.
</span>

@endsection