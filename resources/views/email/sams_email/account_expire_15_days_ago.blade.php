@extends('email.sams_email.foundation')

@section('subject', $subject)

@section('content')


<span style="font-size: 14px; margin-bottom: 25px; display: block;">
Dear <strong>{{ cn($primary_agent, 'name', NULL) ?? $company->name }}</strong>,<br><br>

We would like to kindly remind you that the billing period for your company account, <strong>{{ $company->name }}</strong>, is scheduled to expire on <strong style="color: red;">{{ dDate($company->expired_date) }}</strong>. <br><br>
To ensure uninterrupted access to our services and to avoid any account suspension, we kindly request you to <strong>renew your billing period at your earliest convenience.</strong> <br><br>
If your renewal is already in progress, please disregard this message. <br>
Thank you for your continued trust in <strong>SAMS Global Solutions Ltd.</strong>
@endsection