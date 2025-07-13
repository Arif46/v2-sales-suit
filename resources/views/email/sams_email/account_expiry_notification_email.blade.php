@extends('email.sams_email.foundation')

@section('subject', $subject)

@section('content')


<span style="font-size: 14px; margin-bottom: 25px; display: block;">
Dear <strong>{{ cn($primary_agent, 'name', NULL) ?? $company->name }}</strong>,<br><br>

We hope this message finds you well. <br> We would like to inform you that your company’s billing period <strong>expired on </strong> <strong style="color: red;">{{ dDate($company->expired_date) }}</strong> for the account registered under the name <strong>{{ $company->name }}</strong>. <br><br>
To ensure uninterrupted access to your services, please <strong>extend your billing period at your earliest convenience.</strong> <br>
Failure to renew may result in <strong>temporary suspension of your account.</strong> <br><br>
Thank you for your prompt attention to this matter.
@endsection