@extends('email.sams_email.foundation')

@section('subject', $subject)

@section('content')


<span style="font-size: 14px; margin-bottom: 25px; display: block;">
Dear <strong>{{ cn($primary_agent, 'name', NULL) ?? $company->name }}</strong>,<br><br>

We’re reaching out to remind you that your <strong>SAMS CRM Premium subscription</strong>  will expire on <strong style="color: red;">{{ dDate($company->expired_date) }}</strong>. <br><br>
To ensure uninterrupted access to your account and services, please renew your subscription. <br> <br>
You can access your renewal invoice by logging into your <strong>billing portal</strong>. If you're unable to locate the invoice or require assistance, feel free to contact our support team at <strong>sales@samscrm.co.uk</strong>. <br> <br>
<strong>Please note:</strong> Failure to renew your subscription by the due date will result in a suspension of access to your CRM account. <br> <br>
Thank you for your prompt attention to this matter. <br> <br>
<strong>Best regards,</strong> <br>
SAMS CRM - Sales Team <br>
sales@samscrm.co.uk

@endsection