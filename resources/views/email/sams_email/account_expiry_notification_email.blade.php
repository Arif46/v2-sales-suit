@extends('email.sams_email.foundation')

@section('subject', $subject)

@section('content')


<span style="font-size: 14px; margin-bottom: 25px; display: block;">
Dear <strong>{{ cn($primary_agent, 'name', NULL) ?? $company->name }}</strong>,<br><br>

We are writing to inform you that your SAMS CRM Premium subscription expired on <strong style="color: red;">{{ dDate($company->expired_date) }}</strong> <br> <br> 
As a result, your access to the CRM is at risk of suspension. To ensure continued service and avoid any disruption to your operations, please renew your subscription as soon as possible. <br> <br>
You can log in to your billing portal to view and pay the renewal invoice. If you are unable to locate the invoice or need assistance, please contact us at sales@samscrm.co.uk. <br>
We strongly encourage you to take action promptly to regain access to your account and avoid any further inconvenience.
<br> <br> 
Thank you,<br>
<strong>SAMS CRM - Sales Team</strong> <br>
sales@samscrm.co.uk

@endsection