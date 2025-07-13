@extends('email.sams_email.foundation')

@section('subject', $subject)

@section('content')


<span style="font-size: 14px; margin-bottom: 25px; display: block;">
<strong>Hi Sales Team</strong>,<br><br>

This is a reminder that the client account, <strong>{{ $company->name }}</strong>, is scheduled to expire on <strong style="color: red;">{{ dDate($company->expired_date) }}</strong>. <br><br>
Please ensure that appropriate follow-up communication is made to assist the client with renewing their billing period and to avoid any risk of service suspension. <br><br>
Client Summary: <br>
<strong>Company:</strong>{{ $company->name }} <br>
<strong>Expiry Date:</strong>{{ dDate($company->expired_date) }}<br><br>
Kindly update the CRM once contact is made or the renewal is processed.<br>
Best regards,
@endsection