@extends('email.sams_email.foundation')

@section('subject', $subject)

@section('content')


<span style="font-size: 14px; margin-bottom: 25px; display: block;">
Dear <strong>{{ cn($primary_agent, 'name', NULL) ?? $company->name }}</strong>,<br><br>

This message is to inform you that your company's billing period has expired on <strong style="color: red;">{{ dDate($company->expired_date) }}</strong> registered by the name of <strong>{{ $company->name }}</strong>. Please! re-activate your account by extending your billing period.

@endsection