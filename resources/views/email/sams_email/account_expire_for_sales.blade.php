@extends('email.sams_email.foundation')

@section('subject', $subject)

@section('content')


<span style="font-size: 14px; margin-bottom: 25px; display: block;">
<strong>Dear Sales Team,</strong><br><br>

This is a reminder that the client account for <strong>{{ $company->name }}</strong> is set to expire on <strong style="color: red;">{{ dDate($company->expired_date) }}</strong>. <br><br>
Please reach out to the client to provide assistance with the renewal process and help to ensure there is no disruption to their services. <br> <br>

<strong>Client Summary:</strong> <br>
<strong>Company:</strong>{{ $company->name }} <br>
<strong>Subscription Type :</strong> {{$package_name}} <br>
<strong>Expiry Date:</strong>{{ dDate($company->expired_date) }}<br><br>

Once the renewal is complete, please review the account to ensure the information reflects the correct invoice package the client has paid for.<br> <br>
Thank you for your attention to this matter. <br> <br>

<strong>Best regards,</strong> <br>
SAMS CRM - Technical Support Team
@endsection